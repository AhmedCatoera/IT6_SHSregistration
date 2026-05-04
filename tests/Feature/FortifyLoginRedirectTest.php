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

class FortifyLoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_is_redirected_to_student_dashboard_after_login(): void
    {
        $this->seed();

        $person = Person::factory()->create([
            'birthdate' => '2008-05-05',
            'gender' => 'Male',
            'status' => 'active',
        ]);

        Student::query()->create([
            'person_id' => $person->person_id,
            'lrn' => '123456789012',
            'intent_to_progress' => false,
        ]);

        $student = Student::query()->where('person_id', $person->person_id)->firstOrFail();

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

        Account::query()->create([
            'person_id' => $person->person_id,
            'username' => 'student_login',
            'password' => Hash::make('secret12345'),
            'role' => 'student',
            'status' => 'active',
        ]);

        $response = $this->post('/login', [
            'username' => 'student_login',
            'password' => 'secret12345',
        ]);

        $response->assertRedirect(route('student.dashboard'));
    }
}
