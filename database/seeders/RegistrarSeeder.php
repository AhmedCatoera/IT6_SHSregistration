<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Employee;
use App\Models\Person;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RegistrarSeeder extends Seeder
{
    public function run(): void
    {
        if (Account::query()->where('username', 'registrar')->exists()) {
            return;
        }

        $person = Person::query()->create([
            'first_name' => 'Sample',
            'middle_name' => null,
            'last_name' => 'Registrar',
            'suffix' => null,
            'birthdate' => '1992-05-15',
            'gender' => 'Female',
            'contact_number' => null,
            'email' => 'registrar@example.com',
            'address' => null,
            'status' => 'active',
        ]);

        Employee::query()->create([
            'person_id' => $person->person_id,
            'position' => 'Registrar',
            'date_hired' => now()->toDateString(),
        ]);

        Account::query()->create([
            'person_id' => $person->person_id,
            'username' => 'registrar',
            'password' => Hash::make('password'),
            'role' => 'registrar',
            'status' => 'active',
        ]);
    }
}
