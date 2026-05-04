<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegistrarReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = DB::table('vw_registration_report');

        if ($request->filled('school_year_id')) {
            $query->where('school_year_id', $request->integer('school_year_id'));
        }
        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->integer('grade_level'));
        }
        if ($request->filled('track')) {
            $query->where('track', (string) $request->input('track'));
        }
        if ($request->filled('strand')) {
            $query->where('strand', (string) $request->input('strand'));
        }
        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        $rows = (clone $query)->orderBy('year_start')->orderBy('grade_level')->get();

        $totalAll = (int) $rows->sum('total');

        $kpiPending = (int) $rows->where('status', 'pending')->sum('total');
        $kpiRevision = (int) $rows->where('status', 'for_revision')->sum('total');
        $kpiApproved = (int) $rows->where('status', 'approved')->sum('total');
        $kpiRejected = (int) $rows->where('status', 'rejected')->sum('total');

        $pieLabels = $rows->pluck('strand')->unique()->values();
        $pieData = $pieLabels->map(fn ($strand) => $rows->where('strand', $strand)->sum('total'))->values();

        $barLabels = $rows->pluck('grade_level')->unique()->sort()->values();
        $barData = $barLabels->map(fn ($g) => $rows->where('grade_level', $g)->sum('total'))->values();

        $stackLabels = $rows->pluck('strand')->unique()->sort()->values();
        $statuses = ['pending', 'for_revision', 'approved', 'rejected'];
        $colors = [
            'pending' => 'rgba(245, 158, 11, 0.85)',
            'for_revision' => 'rgba(249, 115, 22, 0.85)',
            'approved' => 'rgba(16, 185, 129, 0.85)',
            'rejected' => 'rgba(239, 68, 68, 0.85)',
        ];
        $stackedDatasets = [];
        foreach ($statuses as $st) {
            $stackedDatasets[] = [
                'label' => str_replace('_', ' ', $st),
                'backgroundColor' => $colors[$st] ?? '#94a3b8',
                'data' => $stackLabels->map(fn ($strand) => (int) $rows->where('strand', $strand)->where('status', $st)->sum('total'))->values(),
            ];
        }

        $regBase = Registration::query()->where('is_active', true);
        if ($request->filled('school_year_id')) {
            $regBase->where('school_year_id', $request->integer('school_year_id'));
        }
        if ($request->filled('grade_level')) {
            $regBase->where('grade_level', $request->integer('grade_level'));
        }
        if ($request->filled('track')) {
            $regBase->where('track', (string) $request->input('track'));
        }
        if ($request->filled('strand')) {
            $regBase->where('strand', (string) $request->input('strand'));
        }
        if ($request->filled('status')) {
            $regBase->where('status', (string) $request->input('status'));
        }

        $trendLabels = [];
        $trendData = [];
        for ($i = 11; $i >= 0; $i--) {
            $start = now()->subMonths($i)->startOfMonth();
            $end = now()->subMonths($i)->endOfMonth();
            $trendLabels[] = $start->format('M Y');
            $trendData[] = (int) (clone $regBase)->whereBetween('created_at', [$start, $end])->count();
        }

        $schoolYears = DB::table('school_years')->orderByDesc('year_start')->get();

        $tracks = DB::table('registrations')->where('is_active', true)->distinct()->orderBy('track')->pluck('track')->filter()->values();
        $strands = DB::table('registrations')->where('is_active', true)->distinct()->orderBy('strand')->pluck('strand')->filter()->values();

        return view('registrar.reports', [
            'rows' => $rows,
            'schoolYears' => $schoolYears,
            'pieLabels' => $pieLabels,
            'pieData' => $pieData,
            'barLabels' => $barLabels,
            'barData' => $barData,
            'stackLabels' => $stackLabels,
            'stackedDatasets' => $stackedDatasets,
            'trendLabels' => $trendLabels,
            'trendData' => $trendData,
            'totalAll' => $totalAll,
            'kpiPending' => $kpiPending,
            'kpiRevision' => $kpiRevision,
            'kpiApproved' => $kpiApproved,
            'kpiRejected' => $kpiRejected,
            'tracks' => $tracks,
            'strands' => $strands,
        ]);
    }
}
