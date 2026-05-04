<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Person;
use App\Models\Registration;
use App\Models\SchoolYear;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReportFiltersTest extends TestCase
{
    use RefreshDatabase;

    public function test_filtered_totals_match_view(): void
    {
        $this->seed();

        $schoolYear = SchoolYear::query()->where('is_active', true)->firstOrFail();

        $this->createRegistration($schoolYear, 'STEM', 'pending');
        $this->createRegistration($schoolYear, 'STEM', 'pending');
        $this->createRegistration($schoolYear, 'ABM', 'approved');

        $expected = (int) DB::table('vw_registration_report')
            ->where('school_year_id', $schoolYear->school_year_id)
            ->where('strand', 'STEM')
            ->where('status', 'pending')
            ->sum('total');

        $registrar = Account::query()->where('username', 'registrar')->firstOrFail();

        $response = $this->actingAs($registrar)->get(route('registrar.reports', [
            'school_year_id' => $schoolYear->school_year_id,
            'strand' => 'STEM',
            'status' => 'pending',
        ]));

        $response->assertOk();
        $response->assertViewHas('totalAll', $expected);
    }

    protected function createRegistration(SchoolYear $schoolYear, string $strand, string $status): void
    {
        $person = Person::factory()->create([
            'birthdate' => '2008-03-03',
            'gender' => 'Male',
            'status' => 'active',
        ]);

        $student = Student::query()->create([
            'person_id' => $person->person_id,
            'lrn' => '8888888'.random_int(100000, 999999),
            'intent_to_progress' => false,
        ]);

        Registration::query()->create([
            'student_id' => $student->student_id,
            'school_year_id' => $schoolYear->school_year_id,
            'grade_level' => 11,
            'track' => 'Academic',
            'strand' => $strand,
            'student_type' => 'fresh',
            'status' => $status,
            'is_active' => true,
        ]);
    }
}
