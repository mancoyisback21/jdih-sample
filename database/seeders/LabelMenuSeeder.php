<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Label;

class LabelMenuSeeder extends Seeder
{
    public function run(): void
    {
        $labels = [
            ['label_name' => 'Bidang Hukum', 'description' => 'Label Hukum'],
            ['label_name' => 'Bidang Pendidikan', 'description' => 'Label Pendidikan'],
            ['label_name' => 'Bidang Kesehatan', 'description' => 'Label Kesehatan'],
            ['label_name' => 'Bidang Ekonomi', 'description' => 'Label Ekonomi'],
            ['label_name' => 'Bidang Lingkungan', 'description' => 'Label Lingkungan'],
        ];
        foreach ($labels as $label) {
            Label::firstOrCreate(['label_name' => $label['label_name']], $label);
        }
    }
} 