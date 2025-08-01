<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Language;

class LanguageMenuSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            ['name' => 'Indonesia', 'code' => 'id'],
            ['name' => 'English', 'code' => 'en'],
            ['name' => 'Jawa', 'code' => 'jv'],
            ['name' => 'Sunda', 'code' => 'su'],
            ['name' => 'Minang', 'code' => 'mi'],
        ];
        foreach ($languages as $lang) {
            Language::firstOrCreate(['code' => $lang['code']], $lang);
        }
    }
} 