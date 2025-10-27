<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $kategoriData = [
            ['nama_kategori' => 'Elektronik'],
            ['nama_kategori' => 'Furniture'],
            ['nama_kategori' => 'Kendaraan'],
            ['nama_kategori' => 'Alat Tulis Kantor'],
            ['nama_kategori' => 'Komputer'],
            ['nama_kategori' => 'Jaringan'],
            ['nama_kategori' => 'Perlengkapan Dapur'],
            ['nama_kategori' => 'Keamanan'],
            ['nama_kategori' => 'Kesehatan'],
            ['nama_kategori' => 'Lainnya'],
        ];

        DB::table('kategori')->insert($kategoriData);
    }
}
