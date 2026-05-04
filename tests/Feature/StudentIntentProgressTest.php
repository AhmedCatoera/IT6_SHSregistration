<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Person;
use App\Models\Registration;
use App\Models\SchoolYear;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentIntentProgressTest extends TestCase
{
    use RefreshDatabase;

    protected function createStudentContext(int $gradeLevel, string $status): array
    {
        $this->seed();

        $person = Person::factory()->create([
            'birthdate' => '2008-05-05',
            'gender' => 'Male',
            'status' => 'active',
        ]);

        $student = Student::query()->create([
            'person_id' => $person->person_id,
            'lrn' => '5555555555'.random_int(100, 999),
            'intent_to_progress' => false,
        ]);

        $schoolYear = SchoolYear::query()->where('is_active', true)->firstOrFail();

        Registration::query()->create([
            'student_id' => $student->student_id,
            'school_year_id' => $schoolYear->school_year_id,
            'grade_level' => $gradeLevel,
            'track' => 'Academic',
            'strand' => 'STEM',
            'student_type' => 'fresh',
            'status' => $status,
            'is_active' => true,
        ]);

        $account = Account::query()->create([
            'person_id' => $person->person_id,
            'username' => 'intent_test_'.uniqid(),
            'password' => Hash::make('secret12345'),
            'role' => 'student',
            'status' => 'active',
        ]);

        return compact('account', 'student');
    }

    public function test_student_can_record_intent_when_approved_and_below_grade_twelve(): void
    {
        ['account' => $account, 'student' => $student] = $this->createStudentContext(11, 'approved');

        $response = $this->actingAs($account)->post(route('student.intent-progress'));

        $response->assertRedirect();
        $response->assertSessionHas('status');
        $this->assertTrue($student->fresh()->intent_to_progress);
    }

    public function test_intent_is_forbidden_when_grade_is_twelve(): void
    {
        ['account' => $account, 'student' => $student] = $this->createStudentContext(12, 'approved');

        $response = $this->actingAs($account)->post(route('student.intent-progress'));

        $response->assertNotFound();
        $this->assertFalse($student->fresh()->intent_to_progress);
    }

    public function test_intent_is_forbidden_when_registration_not_approved(): void
    {
        ['account' => $account, 'student' => $student] = $this->createStudentContext(11, 'pending');

        $response = $this->actingAs($account)->post(route('student.intent-progress'));

        $response->assertNotFound();
        $this->assertFalse($student->fresh()->intent_to_progress);
    }
}
