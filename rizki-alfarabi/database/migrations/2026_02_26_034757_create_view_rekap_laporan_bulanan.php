<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Hapus view jika sudah ada
        DB::statement("DROP VIEW IF EXISTS view_rekap_laporan_bulanan");

        // Buat view baru
        DB::statement("
            CREATE VIEW view_rekap_laporan_bulanan AS
            SELECT
                MONTH(created_at) as bulan,
                YEAR(created_at) as tahun,
                COUNT(*) as jumlah_laporan_masuk,
                SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) as jumlah_diproses,
                SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) as jumlah_selesai,
                SUM(CASE WHEN status = 'Ditolak' THEN 1 ELSE 0 END) as jumlah_ditolak
            FROM laporans
            GROUP BY YEAR(created_at), MONTH(created_at)
            ORDER BY tahun DESC, bulan DESC
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS view_rekap_laporan_bulanan");
    }
};
