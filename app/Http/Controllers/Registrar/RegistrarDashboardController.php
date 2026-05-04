<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegistrarDashboardController extends Controller
{
    public function index(): View
    {
        $base = DB::table('vw_registration_summary');

        $pending = (clone $base)->where('status', 'pending')->where('is_active', 1)->count();
        $revision = (clone $base)->where('status', 'for_revision')->where('is_active', 1)->count();
        $approved = (clone $base)->where('status', 'approved')->where('is_active', 1)->count();
        $rejected = (clone $base)->where('status', 'rejected')->where('is_active', 1)->count();

        $trendLabels = [];
        $trendData = [];
        for ($i = 29; $i >= 0; $i--) {
            $day = now()->subDays($i)->toDateString();
            $trendLabels[] = now()->subDays($i)->format('M j');
            $trendData[] = (int) DB::table('registrations')->whereDate('created_at', $day)->count();
        }

        $recent = DB::table('vw_registration_summary')
            ->orderByDesc('registration_id')
            ->limit(8)
            ->get();

        return view('registrar.dashboard', compact(
            'pending',
            'revision',
            'approved',
            'rejected',
            'trendLabels',
            'trendData',
            'recent'
        ));
    }
}
