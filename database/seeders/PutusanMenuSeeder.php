<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Putusan;

class PutusanMenuSeeder extends Seeder
{
    public function run(): void
    {
        $putusans = [
            ['judul' => 'Putusan Satu', 'nomor' => 'P1', 'tahun' => '2020', 'publish' => true],
            ['judul' => 'Putusan Dua', 'nomor' => 'P2', 'tahun' => '2021', 'publish' => true],
            ['judul' => 'Putusan Tiga', 'nomor' => 'P3', 'tahun' => '2022', 'publish' => true],
            ['judul' => 'Putusan Empat', 'nomor' => 'P4', 'tahun' => '2023', 'publish' => true],
            ['judul' => 'Putusan Lima', 'nomor' => 'P5', 'tahun' => '2024', 'publish' => true],
        ];
        foreach ($putusans as $putusan) {
            Putusan::firstOrCreate(['nomor' => $putusan['nomor']], $putusan);
        }
    }
} 