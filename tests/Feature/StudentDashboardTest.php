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

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_dashboard_when_registered(): void
    {
        $this->seed();

        $person = Person::factory()->create([
            'birthdate' => '2008-05-05',
            'gender' => 'Male',
            'status' => 'active',
        ]);

        $student = Student::query()->create([
            'person_id' => $person->person_id,
            'lrn' => '109876543210',
            'intent_to_progress' => false,
        ]);

        $schoolYear = SchoolYear::query()->where('is_active', true)->firstOrFail();

        Registration::query()->create([
            'student_id' => $student->student_id,
            'school_year_id' => $schoolYear->school_year_id,
            'grade_level' => 11,
            'track' => 'Academic',
            'strand' => 'STEM',
            'student_type' => 'fresh',
            'status' => 'pending',
            'is_active' => true,
        ]);

        $account = Account::query()->create([
            'person_id' => $person->person_id,
            'username' => 'stu_dash',
            'password' => Hash::make('password'),
            'role' => 'student',
            'status' => 'active',
        ]);

        $this->actingAs($account)
            ->get(route('student.dashboard'))
            ->assertOk();
    }
}
