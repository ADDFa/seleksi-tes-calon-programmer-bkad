<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelapor extends Model
{
    protected $table = 'pelapor';

    protected $hidden = ['password', 'remember_token'];

    public function laporan()
    {
        return $this->hasMany(Laporan::class);
    }
}
