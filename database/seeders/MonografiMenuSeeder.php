<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Monografi;

class MonografiMenuSeeder extends Seeder
{
    public function run(): void
    {
        $monografis = [
            ['judul' => 'Monografi Satu', 'thumbnail' => 'mono1.jpg', 'nomor_panggil' => 'A1', 'cetakan' => '1', 'tempat_terbit' => 'Jakarta', 'penerbit' => 'Penerbit A', 'tahun' => '2020', 'fisik' => '200 hlm', 'isbn' => '1234567890', 'nib' => 'NIB1', 'lokasi' => 'Rak 1', 'lampiran' => 'lampiran1.pdf', 'attachment_pdf' => 'mono1.pdf', 'publish' => true, 'type_id' => 1, 'theme_id' => 1, 'language_id' => 1, 'label_id' => 1, 'penulis_id' => 1, 'heading_id' => 1],
            ['judul' => 'Monografi Dua', 'thumbnail' => 'mono2.jpg', 'nomor_panggil' => 'A2', 'cetakan' => '1', 'tempat_terbit' => 'Bandung', 'penerbit' => 'Penerbit B', 'tahun' => '2021', 'fisik' => '210 hlm', 'isbn' => '2234567890', 'nib' => 'NIB2', 'lokasi' => 'Rak 2', 'lampiran' => 'lampiran2.pdf', 'attachment_pdf' => 'mono2.pdf', 'publish' => true, 'type_id' => 1, 'theme_id' => 1, 'language_id' => 1, 'label_id' => 1, 'penulis_id' => 1, 'heading_id' => 1],
            ['judul' => 'Monografi Tiga', 'thumbnail' => 'mono3.jpg', 'nomor_panggil' => 'A3', 'cetakan' => '1', 'tempat_terbit' => 'Surabaya', 'penerbit' => 'Penerbit C', 'tahun' => '2022', 'fisik' => '220 hlm', 'isbn' => '3234567890', 'nib' => 'NIB3', 'lokasi' => 'Rak 3', 'lampiran' => 'lampiran3.pdf', 'attachment_pdf' => 'mono3.pdf', 'publish' => true, 'type_id' => 1, 'theme_id' => 1, 'language_id' => 1, 'label_id' => 1, 'penulis_id' => 1, 'heading_id' => 1],
            ['judul' => 'Monografi Empat', 'thumbnail' => 'mono4.jpg', 'nomor_panggil' => 'A4', 'cetakan' => '1', 'tempat_terbit' => 'Medan', 'penerbit' => 'Penerbit D', 'tahun' => '2023', 'fisik' => '230 hlm', 'isbn' => '4234567890', 'nib' => 'NIB4', 'lokasi' => 'Rak 4', 'lampiran' => 'lampiran4.pdf', 'attachment_pdf' => 'mono4.pdf', 'publish' => true, 'type_id' => 1, 'theme_id' => 1, 'language_id' => 1, 'label_id' => 1, 'penulis_id' => 1, 'heading_id' => 1],
            ['judul' => 'Monografi Lima', 'thumbnail' => 'mono5.jpg', 'nomor_panggil' => 'A5', 'cetakan' => '1', 'tempat_terbit' => 'Makassar', 'penerbit' => 'Penerbit E', 'tahun' => '2024', 'fisik' => '240 hlm', 'isbn' => '5234567890', 'nib' => 'NIB5', 'lokasi' => 'Rak 5', 'lampiran' => 'lampiran5.pdf', 'attachment_pdf' => 'mono5.pdf', 'publish' => true, 'type_id' => 1, 'theme_id' => 1, 'language_id' => 1, 'label_id' => 1, 'penulis_id' => 1, 'heading_id' => 1],
        ];
        foreach ($monografis as $mono) {
            Monografi::firstOrCreate(['judul' => $mono['judul']], $mono);
        }
    }
} 