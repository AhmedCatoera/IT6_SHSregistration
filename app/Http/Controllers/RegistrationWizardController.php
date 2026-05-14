<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\SchoolYear;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegistrationWizardController extends Controller
{
    public function checkLrn(Request $request): JsonResponse
    {
        $lrn = (string) $request->query('lrn', '');
        if (strlen($lrn) < 3) {
            return response()->json(['exists' => false]);
        }

        return response()->json([
            'exists' => Student::query()->where('lrn', $lrn)->exists(),
        ]);
    }

    public function create(): View
    {
        $schoolYears = SchoolYear::query()
            ->where('is_active', true)
            ->where('registration_start', '<=', now())
            ->where('registration_end', '>=', now())
            ->orderBy('year_start')
            ->get();

        $documentTypes = DocumentType::query()
            ->where('is_active', true)
            ->orderBy('document_type_id')
            ->get();

        return view('register.wizard', [
            'schoolYears' => $schoolYears,
            'documentTypes' => $documentTypes,
            'tracks' => config('shs.tracks'),
            'strands' => config('shs.strands'),
            'trackStrands' => config('shs.track_strands'),
            'studentTypes' => config('shs.student_types'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $documentTypes = DocumentType::query()->where('is_active', true)->orderBy('document_type_id')->get();

        $docRules = [];
        foreach ($documentTypes as $dt) {
            $key = 'documents.'.$dt->document_type_id;
            $rule = ['required', 'file', 'max:'.(int) ceil($dt->max_file_size / 1024)];
            $allowed = array_map('trim', explode(',', strtolower($dt->allowed_format)));
            $mimes = collect($allowed)->map(fn ($e) => match ($e) {
                'jpg', 'jpeg' => 'jpeg',
                'png' => 'png',
                'pdf' => 'pdf',
                default => $e,
            })->unique()->implode(',');
            $rule[] = 'mimes:'.$mimes;
            if ($dt->is_required) {
                $docRules[$key] = $rule;
            } else {
                $docRules[$key] = ['nullable', 'file', 'max:'.(int) ceil($dt->max_file_size / 1024), 'mimes:'.$mimes];
            }
        }

        $validated = $request->validate(array_merge([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'suffix' => ['nullable', 'string', 'max:50'],
            'birthdate' => ['required', 'date'],
            'gender' => ['required', 'string', 'max:32'],
            'contact_number' => ['nullable', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'lrn' => ['required', 'string', 'max:32', Rule::unique('students', 'lrn')],
            'g1_first_name' => ['required', 'string', 'max:255'],
            'g1_middle_name' => ['nullable', 'string', 'max:255'],
            'g1_last_name' => ['required', 'string', 'max:255'],
            'g1_suffix' => ['nullable', 'string', 'max:50'],
            'g1_birthdate' => ['required', 'date'],
            'g1_gender' => ['required', 'string', 'max:32'],
            'g1_contact_number' => ['nullable', 'string', 'max:64'],
            'g1_email' => ['nullable', 'email', 'max:255'],
            'g1_address' => ['nullable', 'string'],
            'g1_occupation' => ['nullable', 'string', 'max:255'],
            'g1_relationship' => ['nullable', 'string', 'max:64'],
            'g2_first_name' => ['nullable', 'string', 'max:255'],
            'g2_middle_name' => ['nullable', 'string', 'max:255'],
            'g2_last_name' => ['nullable', 'string', 'max:255'],
            'g2_suffix' => ['nullable', 'string', 'max:50'],
            'g2_birthdate' => ['nullable', 'required_with:g2_first_name', 'date'],
            'g2_gender' => ['nullable', 'required_with:g2_first_name', 'string', 'max:32'],
            'g2_contact_number' => ['nullable', 'string', 'max:64'],
            'g2_email' => ['nullable', 'email', 'max:255'],
            'g2_address' => ['nullable', 'string'],
            'g2_occupation' => ['nullable', 'string', 'max:255'],
            'g2_relationship' => ['nullable', 'string', 'max:64'],
            'school_year_id' => [
                'required',
                Rule::exists('school_years', 'school_year_id')->where(function ($query) {
                    $query->where('is_active', true)
                        ->where('registration_start', '<=', now())
                        ->where('registration_end', '>=', now());
                }),
            ],
            'grade_level' => ['required', 'integer', 'min:11', 'max:12'],
            'track' => ['required', Rule::in(config('shs.tracks'))],
            'strand' => ['required', function ($attribute, $value, $fail) use ($request) {
                $track = $request->input('track');
                $allowed = config('shs.track_strands')[$track] ?? [];
                if (! in_array($value, $allowed)) {
                    $fail("The selected strand is not valid for the chosen track.");
                }
            }],
            'student_type' => ['required', Rule::in(config('shs.student_types'))],
            'username' => ['required', 'string', 'max:255', Rule::unique('accounts', 'username')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], $docRules));

        $passwordHash = Hash::make($validated['password']);

        $g2First = $validated['g2_first_name'] ?? null;

        $bindings = [
            $validated['first_name'],
            $validated['middle_name'] ?? null,
            $validated['last_name'],
            $validated['suffix'] ?? null,
            $validated['birthdate'],
            $validated['gender'],
            $validated['contact_number'] ?? null,
            $validated['email'] ?? null,
            $validated['address'] ?? null,
            $validated['lrn'],
            $validated['g1_first_name'],
            $validated['g1_middle_name'] ?? null,
            $validated['g1_last_name'],
            $validated['g1_suffix'] ?? null,
            $validated['g1_birthdate'],
            $validated['g1_gender'],
            $validated['g1_contact_number'] ?? null,
            $validated['g1_email'] ?? null,
            $validated['g1_address'] ?? null,
            $validated['g1_occupation'] ?? null,
            $validated['g1_relationship'] ?? null,
            $g2First,
            $validated['g2_middle_name'] ?? null,
            $validated['g2_last_name'] ?? null,
            $validated['g2_suffix'] ?? null,
            $validated['g2_birthdate'] ?? null,
            $validated['g2_gender'] ?? null,
            $validated['g2_contact_number'] ?? null,
            $validated['g2_email'] ?? null,
            $validated['g2_address'] ?? null,
            $validated['g2_occupation'] ?? null,
            $validated['g2_relationship'] ?? null,
            $validated['school_year_id'],
            $validated['grade_level'],
            $validated['track'],
            $validated['strand'],
            $validated['student_type'],
            $validated['username'],
            $passwordHash,
        ];

        $placeholders = implode(',', array_fill(0, count($bindings), '?'));

        try {
            DB::beginTransaction();

            DB::statement(
                'CALL sp_register_student('.$placeholders.', @registration_id, @account_id, @student_id)',
                $bindings
            );

            $ids = DB::selectOne('select @registration_id as registration_id, @account_id as account_id, @student_id as student_id');

            $registrationId = (int) $ids->registration_id;

            foreach ($documentTypes as $dt) {
                $file = $request->file('documents.'.$dt->document_type_id);
                if (! $file) {
                    continue;
                }
                $ext = strtolower($file->getClientOriginalExtension());
                $dir = 'documents/'.$registrationId.'/'.$dt->document_type_id;
                $filename = 'v1.'.$ext;
                Storage::disk('local')->putFileAs($dir, $file, $filename);
                $relativePath = $dir.'/'.$filename;

                Document::query()
                    ->where('registration_id', $registrationId)
                    ->where('document_type_id', $dt->document_type_id)
                    ->update(['file_path' => $relativePath]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Registration failed: '.$e->getMessage());
        }

        return redirect()->route('register.success')->with('status', 'Registration submitted successfully. You may sign in.');
    }
}