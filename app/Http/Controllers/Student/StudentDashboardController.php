<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function index(): View
    {
        $student = auth()->user()->student;
        abort_if(! $student, 403);

        $registration = DB::table('vw_student_dashboard')
            ->where('student_id', $student->student_id)
            ->orderByDesc('registration_id')
            ->first();

        $documents = collect();
        $carriedFromLabel = null;

        if ($registration) {
            $documents = DB::table('vw_document_status_per_registration')
                ->where('registration_id', $registration->registration_id)
                ->orderBy('document_type_name')
                ->get();

            if ($registration->carried_from_school_year_id && $registration->carried_from_year_start) {
                $carriedFromLabel = $registration->carried_from_year_start.'–'.$registration->carried_from_year_end;
            }
        }

        return view('student.dashboard', [
            'student' => $student,
            'registration' => $registration,
            'documents' => $documents,
            'carriedFromLabel' => $carriedFromLabel,
        ]);
    }

    public function intentProgress(): RedirectResponse
    {
        $student = auth()->user()->student;
        abort_if(! $student, 403);

        $registration = DB::table('vw_student_dashboard')
            ->where('student_id', $student->student_id)
            ->orderByDesc('registration_id')
            ->first();

        abort_if(! $registration || $registration->status !== 'approved', 404);
        abort_if((int) $registration->grade_level >= 12, 404);

        $student->update(['intent_to_progress' => true]);

        return back()->with('status', 'Your intent to progress has been recorded.');
    }
}
