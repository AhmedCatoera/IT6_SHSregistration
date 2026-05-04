<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Employee;
use App\Models\Person;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LastActiveAdminGuardTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_delete_last_active_administrator(): void
    {
        $this->seed();

        $primaryAdmin = Account::query()->where('username', 'admin')->firstOrFail();

        $personB = Person::factory()->create([
            'first_name' => 'Disabled',
            'last_name' => 'Admin',
            'birthdate' => '1991-02-02',
            'gender' => 'Female',
            'status' => 'active',
        ]);

        Employee::query()->create([
            'person_id' => $personB->person_id,
            'position' => 'Admin',
            'date_hired' => now()->toDateString(),
        ]);

        $disabledAdminActor = Account::query()->create([
            'person_id' => $personB->person_id,
            'username' => 'admin_disabled_actor',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'disabled',
        ]);

        $this->actingAs($disabledAdminActor)
            ->delete(route('admin.users.destroy', $primaryAdmin))
            ->assertSessionHasErrors('account');
    }
}
