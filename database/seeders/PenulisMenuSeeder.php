<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penulis;

class PenulisMenuSeeder extends Seeder
{
    public function run(): void
    {
        $penulis = [
            ['nama_pengarang' => 'Penulis Satu', 'badan' => 'Badan A', 'deskripsi' => 'Deskripsi Penulis 1'],
            ['nama_pengarang' => 'Penulis Dua', 'badan' => 'Badan B', 'deskripsi' => 'Deskripsi Penulis 2'],
            ['nama_pengarang' => 'Penulis Tiga', 'badan' => 'Badan C', 'deskripsi' => 'Deskripsi Penulis 3'],
            ['nama_pengarang' => 'Penulis Empat', 'badan' => 'Badan D', 'deskripsi' => 'Deskripsi Penulis 4'],
            ['nama_pengarang' => 'Penulis Lima', 'badan' => 'Badan E', 'deskripsi' => 'Deskripsi Penulis 5'],
        ];
        foreach ($penulis as $item) {
            Penulis::firstOrCreate(['nama_pengarang' => $item['nama_pengarang']], $item);
        }
    }
} 