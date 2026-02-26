<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelapor extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'no_telepon',
        'alamat',
        'nik'
    ];

    protected $hidden = [
        'alamat',
        'nik',
        'created_at',
        'updated_at'
    ];

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class, 'pelapor_id');
    }
}
