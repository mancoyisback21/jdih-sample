<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Theme;

class ThemeMenuSeeder extends Seeder
{
    public function run(): void
    {
        $themes = [
            ['theme_name' => 'Tema Hukum', 'description' => 'Tema Hukum'],
            ['theme_name' => 'Tema Pendidikan', 'description' => 'Tema Pendidikan'],
            ['theme_name' => 'Tema Kesehatan', 'description' => 'Tema Kesehatan'],
            ['theme_name' => 'Tema Ekonomi', 'description' => 'Tema Ekonomi'],
            ['theme_name' => 'Tema Lingkungan', 'description' => 'Tema Lingkungan'],
        ];
        foreach ($themes as $theme) {
            Theme::firstOrCreate(['theme_name' => $theme['theme_name']], $theme);
        }
    }
} 