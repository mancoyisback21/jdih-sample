<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slider;

class SliderMenuSeeder extends Seeder
{
    public function run(): void
    {
        $sliders = [
            ['title_part_1' => 'Slider 1', 'title_part_2' => 'Bagian 1', 'description' => 'Deskripsi slider 1', 'image_url' => 'slider1.jpg', 'order' => 1, 'status' => 'active'],
            ['title_part_1' => 'Slider 2', 'title_part_2' => 'Bagian 2', 'description' => 'Deskripsi slider 2', 'image_url' => 'slider2.jpg', 'order' => 2, 'status' => 'active'],
            ['title_part_1' => 'Slider 3', 'title_part_2' => 'Bagian 3', 'description' => 'Deskripsi slider 3', 'image_url' => 'slider3.jpg', 'order' => 3, 'status' => 'active'],
            ['title_part_1' => 'Slider 4', 'title_part_2' => 'Bagian 4', 'description' => 'Deskripsi slider 4', 'image_url' => 'slider4.jpg', 'order' => 4, 'status' => 'active'],
            ['title_part_1' => 'Slider 5', 'title_part_2' => 'Bagian 5', 'description' => 'Deskripsi slider 5', 'image_url' => 'slider5.jpg', 'order' => 5, 'status' => 'active'],
        ];
        foreach ($sliders as $slider) {
            Slider::firstOrCreate(['title_part_1' => $slider['title_part_1']], $slider);
        }
    }
} 