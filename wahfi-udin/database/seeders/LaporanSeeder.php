<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Laporan;
use App\Models\KategoriLaporan;
use App\Models\Pelapor;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        $kategoriIds = KategoriLaporan::pluck('id')->toArray();
        $pelaporIds  = Pelapor::pluck('id')->toArray();

        $statuses = ['Diajukan', 'Diproses', 'Selesai', 'Ditolak'];

        for ($i = 1; $i <= 60; $i++) {  // 60 > 50
            Laporan::create([
                'kategori_laporan_id' => $faker->randomElement($kategoriIds),
                'pelapor_id'          => $faker->randomElement($pelaporIds),
                'judul'               => $faker->sentence(5),
                'isi_laporan'         => $faker->paragraph(4),
                'lokasi'              => $faker->city . ', Bengkulu',
                'foto'                => null, // bisa tambah path dummy kalau mau
                'status'              => $faker->randomElement($statuses),
                'created_at'          => $faker->dateTimeBetween('-6 months', 'now'),
            ]);
        }
    }
}