<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE VIEW view_rekap_laporan_bulanan AS
            SELECT 
                MONTH(created_at) AS bulan,
                YEAR(created_at) AS tahun,
                COUNT(*) AS jumlah_laporan_masuk,
                SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) AS jumlah_diproses,
                SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS jumlah_selesai,
                SUM(CASE WHEN status = 'Ditolak' THEN 1 ELSE 0 END) AS jumlah_ditolak
            FROM laporan
            GROUP BY YEAR(created_at), MONTH(created_at)
            ORDER BY tahun DESC, bulan DESC
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS view_rekap_laporan_bulanan");
    }
};
