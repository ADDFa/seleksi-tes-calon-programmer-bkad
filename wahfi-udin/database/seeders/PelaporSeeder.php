<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelapor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PelaporSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        for ($i = 1; $i <= 25; $i++) {  // 25 > 20
            Pelapor::create([
                'nama'       => $faker->name,
                'email'      => $faker->unique()->safeEmail,
                'no_telepon' => $faker->phoneNumber,
                'alamat'     => $faker->address,
                'nik'        => $faker->numerify('###############'), // 16 digit realistis
                'password'   => Hash::make('password123'),
                'remember_token' => Str::random(10),
            ]);
        }
    }
}