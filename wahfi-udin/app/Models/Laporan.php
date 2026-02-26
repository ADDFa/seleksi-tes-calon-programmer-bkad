<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $casts = [
        'status' => 'string',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriLaporan::class, 'kategori_laporan_id');
    }

    public function pelapor()
    {
        return $this->belongsTo(Pelapor::class);
    }

    public function tanggapan()
    {
        return $this->hasMany(Tanggapan::class);
    }
}
