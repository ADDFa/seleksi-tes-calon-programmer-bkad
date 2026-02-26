<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriLaporan;

class KategoriLaporanSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Infrastruktur Jalan & Jembatan', 'deskripsi' => 'Kerusakan jalan, lubang, jembatan rusak'],
            ['nama_kategori' => 'Lingkungan & Sampah', 'deskripsi' => 'Tumpukan sampah, banjir, pencemaran sungai'],
            ['nama_kategori' => 'Kriminalitas & Keamanan', 'deskripsi' => 'Pencurian, tawuran, tindak kekerasan'],
            ['nama_kategori' => 'Pelayanan Publik', 'deskripsi' => 'Keluhan pelayanan kantor pemerintah, rumah sakit'],
            ['nama_kategori' => 'Pendidikan & Kesehatan', 'deskripsi' => 'Fasilitas sekolah rusak, kekurangan obat di puskesmas'],
            ['nama_kategori' => 'Lain-lain', 'deskripsi' => 'Pengaduan umum yang tidak masuk kategori di atas'],
        ];

        KategoriLaporan::insert($kategoris);
    }
}