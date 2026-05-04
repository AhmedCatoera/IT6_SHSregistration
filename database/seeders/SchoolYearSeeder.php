<?php

namespace Database\Seeders;

use App\Models\SchoolYear;
use Illuminate\Database\Seeder;

class SchoolYearSeeder extends Seeder
{
    public function run(): void
    {
        $openStart = now()->subMonth();
        $openEnd = now()->addMonths(6);

        SchoolYear::query()->firstOrCreate(
            ['year_start' => 2024, 'year_end' => 2025],
            [
                'registration_start' => $openStart->copy()->subYear(),
                'registration_end' => $openEnd->copy()->subYear(),
                'is_active' => false,
            ]
        );

        SchoolYear::query()->firstOrCreate(
            ['year_start' => 2025, 'year_end' => 2026],
            [
                'registration_start' => $openStart,
                'registration_end' => $openEnd,
                'is_active' => true,
            ]
        );

        SchoolYear::query()->firstOrCreate(
            ['year_start' => 2026, 'year_end' => 2027],
            [
                'registration_start' => $openStart->copy()->addYear(),
                'registration_end' => $openEnd->copy()->addYear(),
                'is_active' => false,
            ]
        );
    }
}
