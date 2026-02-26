<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW view_rekap_laporan_bulanan AS
            SELECT 
                MONTH(laporan.created_at) AS bulan,
                YEAR(laporan.created_at)  AS tahun,
                
                COUNT(*) AS jumlah_laporan_masuk,
                
                SUM(CASE WHEN laporan.status = 'Diproses' THEN 1 ELSE 0 END) AS jumlah_diproses,
                SUM(CASE WHEN laporan.status = 'Selesai'  THEN 1 ELSE 0 END) AS jumlah_selesai,
                SUM(CASE WHEN laporan.status = 'Ditolak'  THEN 1 ELSE 0 END) AS jumlah_ditolak
                
            FROM laporan
            GROUP BY 
                YEAR(laporan.created_at),
                MONTH(laporan.created_at)
            ORDER BY 
                tahun DESC,
                bulan DESC;
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS view_rekap_laporan_bulanan');
    }
};