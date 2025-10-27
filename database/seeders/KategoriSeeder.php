<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategori')->insert([
            ['nama_kategori' => 'Roda Dua', 'deskripsi' => 'Motor'],
            ['nama_kategori' => 'Roda Empat', 'deskripsi' => 'Mobil'],
        ]);
    }
}
