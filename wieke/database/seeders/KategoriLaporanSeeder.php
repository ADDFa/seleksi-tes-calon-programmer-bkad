<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\facades\DB;

class KategoriLaporanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('kategori_laporan')->insert([
        ['nama_kategori' => 'Infrastruktur'],
        ['nama_kategori' => 'Keamanan'],
        ['nama_kategori' => 'Lingkungan'],
        ['nama_kategori' => 'Pelayanan Publik'],
        ['nama_kategori' => 'Sosial'],
    ]);
    }
}
