<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tanggapan;
use App\Models\Laporan;
use App\Models\User; // petugas/admin

class TanggapanSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        $laporanIds = Laporan::pluck('id')->toArray();
        $petugasIds = User::pluck('id');  // ini sudah Collection

        // Buat minimal 5 petugas dummy kalau belum ada
        if ($petugasIds->isEmpty()) {
            for ($p = 1; $p <= 5; $p++) {
                $user = User::create([
                    'name'     => "Petugas $p",
                    'email'    => "petugas$p@example.com",
                    'password' => bcrypt('password'),
                ]);
                $petugasIds = User::pluck('id');  // refresh setelah create user
            }
        }

        for ($i = 1; $i <= 40; $i++) {  // 40 > 30
            Tanggapan::create([
                'laporan_id'    => $faker->randomElement($laporanIds),
                'user_id'       => $faker->randomElement($petugasIds),
                'isi_tanggapan' => $faker->paragraph(2),
                'created_at'    => $faker->dateTimeBetween('-3 months', 'now'),
            ]);
        }
    }
}