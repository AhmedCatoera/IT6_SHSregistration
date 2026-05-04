<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Employee;
use App\Models\Person;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (Account::query()->where('username', 'admin')->exists()) {
            return;
        }

        $person = Person::query()->create([
            'first_name' => 'System',
            'middle_name' => null,
            'last_name' => 'Administrator',
            'suffix' => null,
            'birthdate' => '1990-01-01',
            'gender' => 'Male',
            'contact_number' => null,
            'email' => 'admin@example.com',
            'address' => null,
            'status' => 'active',
        ]);

        Employee::query()->create([
            'person_id' => $person->person_id,
            'position' => 'Administrator',
            'date_hired' => now()->toDateString(),
        ]);

        Account::query()->create([
            'person_id' => $person->person_id,
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }
}
