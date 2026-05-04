<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Person;
use App\Models\Registration;
use App\Models\SchoolYear;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrarRegistrationFiltersTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_filter_limits_results(): void
    {
        $this->seed();

        $schoolYear = SchoolYear::query()->where('is_active', true)->firstOrFail();

        $pending = $this->makeStudentRegistration('Pending Student', 'pending', $schoolYear);
        $this->makeStudentRegistration('Approved Student', 'approved', $schoolYear);

        $registrar = Account::query()->where('username', 'registrar')->firstOrFail();

        $response = $this->actingAs($registrar)->get(route('registrar.registrations.index', ['status' => 'pending']));

        $response->assertOk();
        $response->assertSee('Pending Student');
        $response->assertDontSee('Approved Student');
    }

    /**
     * @return array{student: Student, registration: Registration}
     */
    protected function makeStudentRegistration(string $fullName, string $status, SchoolYear $schoolYear): array
    {
        $parts = explode(' ', $fullName, 2);
        $first = $parts[0];
        $last = $parts[1] ?? 'User';

        $person = Person::factory()->create([
            'first_name' => $first,
            'last_name' => $last,
            'birthdate' => '2009-01-01',
            'gender' => 'Female',
            'status' => 'active',
        ]);

        $student = Student::query()->create([
            'person_id' => $person->person_id,
            'lrn' => '7777777'.random_int(100000, 999999),
            'intent_to_progress' => false,
        ]);

        $registration = Registration::query()->create([
            'student_id' => $student->student_id,
            'school_year_id' => $schoolYear->school_year_id,
            'grade_level' => 11,
            'track' => 'Academic',
            'strand' => 'STEM',
            'student_type' => 'fresh',
            'status' => $status,
            'is_active' => true,
        ]);

        return compact('student', 'registration');
    }
}
