<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Report Card', 'description' => 'Latest report card', 'is_required' => true],
            ['name' => 'Birth Certificate', 'description' => 'PSA or local civil registrar copy', 'is_required' => true],
            ['name' => 'Good Moral Certificate', 'description' => 'Certificate of good moral character', 'is_required' => true],
        ];

        foreach ($types as $t) {
            DocumentType::query()->firstOrCreate(
                ['name' => $t['name']],
                [
                    'description' => $t['description'],
                    'allowed_format' => 'pdf,jpg,jpeg,png',
                    'max_file_size' => 5 * 1024 * 1024,
                    'is_required' => $t['is_required'],
                    'is_active' => true,
                ]
            );
        }
    }
}
