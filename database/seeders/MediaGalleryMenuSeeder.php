<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MediaGallery;

class MediaGalleryMenuSeeder extends Seeder
{
    public function run(): void
    {
        $media = [
            ['news_id' => 1, 'file_path' => 'media-gallery/sample1.jpg', 'caption' => 'Gambar 1', 'media_type' => 'image', 'order' => 1],
            ['news_id' => 1, 'file_path' => 'media-gallery/sample2.jpg', 'caption' => 'Gambar 2', 'media_type' => 'image', 'order' => 2],
            ['news_id' => 1, 'file_path' => 'media-gallery/sample3.jpg', 'caption' => 'Gambar 3', 'media_type' => 'image', 'order' => 3],
            ['news_id' => 1, 'file_path' => 'media-gallery/sample4.jpg', 'caption' => 'Gambar 4', 'media_type' => 'image', 'order' => 4],
            ['news_id' => 1, 'file_path' => 'media-gallery/sample5.jpg', 'caption' => 'Gambar 5', 'media_type' => 'image', 'order' => 5],
        ];
        foreach ($media as $item) {
            MediaGallery::firstOrCreate(['file_path' => $item['file_path']], $item);
        }
    }
} 