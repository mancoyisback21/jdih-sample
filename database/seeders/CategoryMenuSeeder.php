<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoryMenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Hukum', 'slug' => 'hukum', 'description' => 'Kategori Hukum'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'description' => 'Kategori Pendidikan'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan', 'description' => 'Kategori Kesehatan'],
            ['name' => 'Ekonomi', 'slug' => 'ekonomi', 'description' => 'Kategori Ekonomi'],
            ['name' => 'Lingkungan', 'slug' => 'lingkungan', 'description' => 'Kategori Lingkungan'],
        ];
        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
} 