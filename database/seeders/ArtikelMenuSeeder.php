<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;

class ArtikelMenuSeeder extends Seeder
{
    public function run(): void
    {
        $artikels = [
            ['judul' => 'Artikel Satu', 'deskripsi' => 'Deskripsi artikel satu', 'tahun_artikel' => '2020', 'tempat_artikel' => 'Jakarta', 'tanggal_artikel' => '2020-01-01', 'lokasi' => 'Rak 1', 'attachment_pdf' => 'artikel1.pdf', 'publish' => true],
            ['judul' => 'Artikel Dua', 'deskripsi' => 'Deskripsi artikel dua', 'tahun_artikel' => '2021', 'tempat_artikel' => 'Bandung', 'tanggal_artikel' => '2021-02-01', 'lokasi' => 'Rak 2', 'attachment_pdf' => 'artikel2.pdf', 'publish' => true],
            ['judul' => 'Artikel Tiga', 'deskripsi' => 'Deskripsi artikel tiga', 'tahun_artikel' => '2022', 'tempat_artikel' => 'Surabaya', 'tanggal_artikel' => '2022-03-01', 'lokasi' => 'Rak 3', 'attachment_pdf' => 'artikel3.pdf', 'publish' => true],
            ['judul' => 'Artikel Empat', 'deskripsi' => 'Deskripsi artikel empat', 'tahun_artikel' => '2023', 'tempat_artikel' => 'Medan', 'tanggal_artikel' => '2023-04-01', 'lokasi' => 'Rak 4', 'attachment_pdf' => 'artikel4.pdf', 'publish' => true],
            ['judul' => 'Artikel Lima', 'deskripsi' => 'Deskripsi artikel lima', 'tahun_artikel' => '2024', 'tempat_artikel' => 'Makassar', 'tanggal_artikel' => '2024-05-01', 'lokasi' => 'Rak 5', 'attachment_pdf' => 'artikel5.pdf', 'publish' => true],
        ];
        foreach ($artikels as $artikel) {
            Artikel::firstOrCreate(['judul' => $artikel['judul']], $artikel);
        }
    }
} 