<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminStudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::query()->with('person');

        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->whereHas('person', function ($sub) use ($q) {
                $sub->where('first_name', 'like', $q)
                    ->orWhere('last_name', 'like', $q)
                    ->orWhere('email', 'like', $q);
            })->orWhere('lrn', 'like', $q);
        }

        $students = $query->orderByDesc('student_id')->paginate(20)->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    public function edit(Student $student): View
    {
        $student->load('person');
        $registration = Registration::query()
            ->where('student_id', $student->student_id)
            ->where('is_active', true)
            ->orderByDesc('registration_id')
            ->first();

        $lockAcademic = $registration
            && (int) $registration->grade_level === 12
            && $registration->student_type === 'returning';

        return view('admin.students.edit', compact('student', 'registration', 'lockAcademic'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->load('person');

        $personRules = [
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'suffix' => ['nullable', 'string', 'max:50'],
            'birthdate' => ['required', 'date'],
            'gender' => ['required', 'string', 'max:32'],
            'contact_number' => ['nullable', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'lrn' => ['required', 'string', 'max:32', Rule::unique('students', 'lrn')->ignore($student->student_id, 'student_id')],
        ];

        $registration = Registration::query()
            ->where('student_id', $student->student_id)
            ->where('is_active', true)
            ->orderByDesc('registration_id')
            ->first();

        $lockAcademic = $registration
            && (int) $registration->grade_level === 12
            && $registration->student_type === 'returning';

        $regRules = [];
        if ($registration && ! $lockAcademic) {
            $regRules = [
                'track' => ['required', Rule::in(config('shs.tracks'))],
                'strand' => ['required', Rule::in(config('shs.strands'))],
            ];
        }

        $data = $request->validate(array_merge($personRules, $regRules));

        $student->person->update(collect($data)->only([
            'first_name', 'middle_name', 'last_name', 'suffix', 'birthdate',
            'gender', 'contact_number', 'email', 'address',
        ])->all());

        $student->update(['lrn' => $data['lrn']]);

        if ($registration && ! $lockAcademic && isset($data['track'], $data['strand'])) {
            $registration->update([
                'track' => $data['track'],
                'strand' => $data['strand'],
            ]);
        }

        return redirect()->route('admin.students.index')->with('status', 'Student updated.');
    }
}
