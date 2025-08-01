<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentVersion;

class DocumentVersionMenuSeeder extends Seeder
{
    public function run(): void
    {
        $versions = [
            ['version_number' => 1, 'title' => 'Versi 1', 'document_number' => 'D1', 'document_year' => 2020],
            ['version_number' => 2, 'title' => 'Versi 2', 'document_number' => 'D2', 'document_year' => 2021],
            ['version_number' => 3, 'title' => 'Versi 3', 'document_number' => 'D3', 'document_year' => 2022],
            ['version_number' => 4, 'title' => 'Versi 4', 'document_number' => 'D4', 'document_year' => 2023],
            ['version_number' => 5, 'title' => 'Versi 5', 'document_number' => 'D5', 'document_year' => 2024],
        ];
        foreach ($versions as $ver) {
            DocumentVersion::firstOrCreate(['version_number' => $ver['version_number']], $ver);
        }
    }
} 