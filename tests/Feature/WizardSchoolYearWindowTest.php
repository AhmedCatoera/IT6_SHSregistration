<?php

namespace Tests\Feature;

use App\Models\DocumentType;
use App\Models\SchoolYear;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class WizardSchoolYearWindowTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_rejects_inactive_school_year_even_when_global_window_open(): void
    {
        $this->seed();

        $inactiveSy = SchoolYear::query()->where('is_active', false)->where('year_start', 2024)->firstOrFail();
        $this->assertTrue(SchoolYear::query()
            ->where('is_active', true)
            ->where('registration_start', '<=', now())
            ->where('registration_end', '>=', now())
            ->exists());

        $documents = [];
        foreach (DocumentType::query()->orderBy('document_type_id')->get() as $dt) {
            $documents[$dt->document_type_id] = UploadedFile::fake()->create('doc-'.$dt->document_type_id.'.pdf', 200, 'application/pdf');
        }

        $payload = [
            'first_name' => 'Test',
            'middle_name' => null,
            'last_name' => 'Student',
            'suffix' => null,
            'birthdate' => '2010-01-15',
            'gender' => 'Male',
            'contact_number' => null,
            'email' => 'student_wizard_sy@example.com',
            'address' => null,
            'lrn' => '109876543210',
            'g1_first_name' => 'Guard',
            'g1_middle_name' => null,
            'g1_last_name' => 'One',
            'g1_suffix' => null,
            'g1_birthdate' => '1985-06-01',
            'g1_gender' => 'Female',
            'g1_contact_number' => null,
            'g1_email' => 'g1@example.com',
            'g1_address' => null,
            'g1_occupation' => null,
            'g1_relationship' => 'Mother',
            'school_year_id' => $inactiveSy->school_year_id,
            'grade_level' => 11,
            'track' => 'Academic',
            'strand' => 'STEM',
            'student_type' => 'fresh',
            'username' => 'wizard_sy_window_user',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'documents' => $documents,
        ];

        $response = $this->post(route('register.store'), $payload);

        $response->assertSessionHasErrors('school_year_id');
    }
}
