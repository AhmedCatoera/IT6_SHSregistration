<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegistrarRegistrationController extends Controller
{
    protected function registrarEmployeeId(): int
    {
        $emp = auth()->user()->employee;
        abort_if(! $emp, 403);

        return (int) $emp->employee_id;
    }

    public function index(Request $request): View
    {
        $query = DB::table('vw_registration_summary');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('school_year_id')) {
            $query->where('school_year_id', $request->integer('school_year_id'));
        }
        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->integer('grade_level'));
        }
        if ($request->filled('strand')) {
            $query->where('strand', $request->string('strand'));
        }
        if ($request->filled('track')) {
            $query->where('track', $request->string('track'));
        }
        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->where(function ($sub) use ($q) {
                $sub->where('student_name', 'like', $q)
                    ->orWhere('lrn', 'like', $q);
            });
        }

        $registrations = $query->orderByDesc('registration_id')->paginate(20)->withQueryString();

        $schoolYears = DB::table('school_years')->orderByDesc('year_start')->get();

        return view('registrar.registrations.index', compact('registrations', 'schoolYears'));
    }

    public function show(Registration $registration): View
    {
        $summary = DB::table('vw_registration_summary')
            ->where('registration_id', $registration->registration_id)
            ->first();

        $documents = DB::table('vw_document_status_per_registration')
            ->where('registration_id', $registration->registration_id)
            ->orderBy('document_type_name')
            ->get();

        $registration->load([
            'student.person',
            'student.guardians.person',
            'schoolYear',
            'carriedFromSchoolYear',
        ]);

        $carriedFromLabel = null;
        if ($registration->carried_from_school_year_id && $registration->carriedFromSchoolYear) {
            $carriedFromLabel = $registration->carriedFromSchoolYear->year_start.'–'.$registration->carriedFromSchoolYear->year_end;
        }

        $intentToProgress = $registration->student->intent_to_progress ?? false;

        $activity = DB::table('document_validations as dv')
            ->join('documents as d', 'd.document_id', '=', 'dv.document_id')
            ->join('document_types as dt', 'dt.document_type_id', '=', 'd.document_type_id')
            ->where('d.registration_id', $registration->registration_id)
            ->orderByDesc('dv.validation_id')
            ->select([
                'dv.validation_id',
                'dv.status',
                'dv.remarks',
                'dv.created_at',
                'dv.updated_at',
                'dt.name as document_type_name',
            ])
            ->limit(60)
            ->get();

        return view('registrar.registrations.show', compact('registration', 'summary', 'documents', 'carriedFromLabel', 'intentToProgress', 'activity'));
    }

    public function approve(Registration $registration): RedirectResponse
    {
        DB::statement('CALL sp_validate_registration(?, ?, ?)', [
            $registration->registration_id,
            'approve',
            $this->registrarEmployeeId(),
        ]);

        return back()->with('status', 'Registration approved.');
    }

    public function reject(Registration $registration): RedirectResponse
    {
        DB::statement('CALL sp_validate_registration(?, ?, ?)', [
            $registration->registration_id,
            'reject',
            $this->registrarEmployeeId(),
        ]);

        return back()->with('status', 'Registration rejected.');
    }

    public function requestRevision(Registration $registration): RedirectResponse
    {
        DB::statement('CALL sp_validate_registration(?, ?, ?)', [
            $registration->registration_id,
            'for_revision',
            $this->registrarEmployeeId(),
        ]);

        return back()->with('status', 'Revision requested for all documents.');
    }

    public function archive(Registration $registration): RedirectResponse
    {
        DB::statement('CALL sp_archive_registration(?, ?)', [$registration->registration_id, 1]);

        return back()->with('status', 'Registration archived.');
    }

    public function restore(Registration $registration): RedirectResponse
    {
        DB::statement('CALL sp_archive_registration(?, ?)', [$registration->registration_id, 0]);

        return back()->with('status', 'Registration restored.');
    }

    public function progress(Registration $registration): RedirectResponse
    {
        try {
            DB::statement('CALL sp_progress_student(?, ?)', [
                $registration->registration_id,
                $this->registrarEmployeeId(),
            ]);
        } catch (\Throwable $e) {
            return back()->with('error', 'Progression failed: '.$e->getMessage());
        }

        return back()->with('status', 'Student progressed to the next school year.');
    }
}
