<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class RegistrarExportController extends Controller
{
    public function exportRegistration(Registration $registration): Response
    {
        $summary = DB::table('vw_registration_summary')
            ->where('registration_id', $registration->registration_id)
            ->first();

        $documents = DB::table('vw_document_status_per_registration')
            ->where('registration_id', $registration->registration_id)
            ->orderBy('document_type_name')
            ->get();

        $pdf = Pdf::loadView('registrar.exports.registration', [
            'summary' => $summary,
            'documents' => $documents,
        ]);

        return $pdf->download('registration-'.$registration->registration_id.'.pdf');
    }

    public function exportReport(Request $request): Response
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

        $rows = $query->orderBy('year_start')->orderBy('grade_level')->get();

        $filterLabels = [];
        $f = $request->only(['school_year_id', 'grade_level', 'track', 'strand', 'status']);
        if (! empty($f['school_year_id'])) {
            $sy = DB::table('school_years')->where('school_year_id', (int) $f['school_year_id'])->first();
            $filterLabels[] = $sy ? 'SY '.$sy->year_start.'–'.$sy->year_end : 'SY #'.$f['school_year_id'];
        }
        if (isset($f['grade_level']) && $f['grade_level'] !== '') {
            $filterLabels[] = 'Grade '.$f['grade_level'];
        }
        if (! empty($f['track'])) {
            $filterLabels[] = 'Track: '.$f['track'];
        }
        if (! empty($f['strand'])) {
            $filterLabels[] = 'Strand: '.$f['strand'];
        }
        if (! empty($f['status'])) {
            $filterLabels[] = 'Status: '.$f['status'];
        }

        $pdf = Pdf::loadView('registrar.exports.report', [
            'rows' => $rows,
            'filters' => $f,
            'filterLabels' => $filterLabels,
        ]);

        return $pdf->download('registration-report.pdf');
    }
}
