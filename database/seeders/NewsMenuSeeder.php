<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;

class NewsMenuSeeder extends Seeder
{
    public function run(): void
    {
        $news = [
            [
                'user_id' => 1,
                'title' => 'Berita Satu',
                'slug' => 'berita-satu',
                'content' => 'Isi berita satu',
                'status' => 'published',
            ],
            [
                'user_id' => 1,
                'title' => 'Berita Dua',
                'slug' => 'berita-dua',
                'content' => 'Isi berita dua',
                'status' => 'published',
            ],
            [
                'user_id' => 1,
                'title' => 'Berita Tiga',
                'slug' => 'berita-tiga',
                'content' => 'Isi berita tiga',
                'status' => 'published',
            ],
            [
                'user_id' => 1,
                'title' => 'Berita Empat',
                'slug' => 'berita-empat',
                'content' => 'Isi berita empat',
                'status' => 'published',
            ],
            [
                'user_id' => 1,
                'title' => 'Berita Lima',
                'slug' => 'berita-lima',
                'content' => 'Isi berita lima',
                'status' => 'published',
            ],
        ];
        foreach ($news as $item) {
            News::firstOrCreate(['slug' => $item['slug']], $item);
        }
    }
} 