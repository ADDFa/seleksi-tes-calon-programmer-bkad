<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriLaporan;
use App\Models\Pelapor;
use App\Models\Laporan;
use App\Models\Tanggapan;
use App\Models\User;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat users
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Petugas 1',
            'email' => 'petugas1@example.com',
            'password' => bcrypt('password'),
            'role' => 'petugas'
        ]);

        User::create([
            'name' => 'Petugas 2',
            'email' => 'petugas2@example.com',
            'password' => bcrypt('password'),
            'role' => 'petugas'
        ]);

        // Buat 5 kategori laporan
        $kategoris = [
            ['Infrastruktur Jalan', 'Laporan terkait kerusakan jalan, jembatan, dan fasilitas umum'],
            ['Lingkungan Hidup', 'Laporan terkait sampah, polusi, dan kebersihan lingkungan'],
            ['Keamanan', 'Laporan terkait gangguan keamanan dan ketertiban'],
            ['Pelayanan Publik', 'Laporan terkait pelayanan pemerintah daerah'],
            ['Bencana Alam', 'Laporan terkait bencana alam dan keadaan darurat']
        ];

        foreach ($kategoris as $kategori) {
            KategoriLaporan::create([
                'nama_kategori' => $kategori[0],
                'deskripsi' => $kategori[1]
            ]);
        }

        // Buat 20 pelapor
        $kota = ['Jakarta', 'Surabaya', 'Bandung', 'Medan', 'Semarang', 'Makassar', 'Palembang', 'Depok', 'Tangerang', 'Bekasi'];
        $jalan = ['Jl. Merdeka', 'Jl. Sudirman', 'Jl. Ahmad Yani', 'Jl. Gatot Subroto', 'Jl. Diponegoro'];

        for ($i = 1; $i <= 20; $i++) {
            Pelapor::create([
                'nama' => 'Pelapor ' . $i,
                'email' => 'pelapor' . $i . '@example.com',
                'no_telepon' => '08' . rand(1000000000, 9999999999),
                'alamat' => $jalan[array_rand($jalan)] . ' No. ' . rand(1, 100) . ', ' . $kota[array_rand($kota)],
                'nik' => rand(1000000000000000, 9999999999999999)
            ]);
        }

        // Buat 50 laporan
        $statuses = ['Diajukan', 'Diproses', 'Selesai', 'Ditolak'];
        $juduls = [
            'Infrastruktur Jalan' => ['Jalan berlubang', 'Trotoar rusak', 'Lampu penerangan mati', 'Drainase tersumbat'],
            'Lingkungan Hidup' => ['Tumpukan sampah', 'Pencemaran sungai', 'Polusi udara', 'Bau tidak sedap'],
            'Keamanan' => ['Pencurian', 'Perkelahian', 'Peredaran narkoba', 'Geng motor'],
            'Pelayanan Publik' => ['Antrian panjang', 'Petugas tidak ramah', 'Berkas hilang', 'Pelayanan lambat'],
            'Bencana Alam' => ['Banjir', 'Tanah longsor', 'Angin kencang', 'Kebakaran']
        ];

        $pelaporIds = Pelapor::pluck('id')->toArray();
        $kategoriIds = KategoriLaporan::pluck('id', 'nama_kategori')->toArray();

        for ($i = 1; $i <= 50; $i++) {
            $kategoriNama = array_rand($juduls);
            $kategoriId = $kategoriIds[$kategoriNama];
            $status = $statuses[array_rand($statuses)];

            Laporan::create([
                'judul_laporan' => $juduls[$kategoriNama][array_rand($juduls[$kategoriNama])] . ' - ' . $i,
                'isi_laporan' => 'Laporan mengenai ' . $juduls[$kategoriNama][array_rand($juduls[$kategoriNama])] . ' di lingkungan sekitar.',
                'tanggal_kejadian' => Carbon::now()->subDays(rand(1, 90)),
                'lokasi_kejadian' => $jalan[array_rand($jalan)] . ' RT ' . rand(1, 10) . '/RW ' . rand(1, 10),
                'status' => $status,
                'kategori_id' => $kategoriId,
                'pelapor_id' => $pelaporIds[array_rand($pelaporIds)],
                'created_at' => Carbon::now()->subDays(rand(1, 90))
            ]);
        }

        // Buat 30 tanggapan
        $userIds = User::pluck('id')->toArray();
        $laporanIds = Laporan::pluck('id')->toArray();

        for ($i = 1; $i <= 30; $i++) {
            Tanggapan::create([
                'isi_tanggapan' => 'Tanggapan petugas untuk laporan ini: ' . rand(1, 100),
                'laporan_id' => $laporanIds[array_rand($laporanIds)],
                'user_id' => $userIds[array_rand($userIds)],
                'created_at' => Carbon::now()->subDays(rand(1, 30))
            ]);
        }
    }
}
