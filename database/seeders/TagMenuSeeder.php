<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagMenuSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'Populer', 'slug' => 'populer'],
            ['name' => 'Baru', 'slug' => 'baru'],
            ['name' => 'Penting', 'slug' => 'penting'],
            ['name' => 'Resmi', 'slug' => 'resmi'],
            ['name' => 'Umum', 'slug' => 'umum'],
        ];
        foreach ($tags as $tag) {
            Tag::firstOrCreate(['slug' => $tag['slug']], $tag);
        }
    }
} 