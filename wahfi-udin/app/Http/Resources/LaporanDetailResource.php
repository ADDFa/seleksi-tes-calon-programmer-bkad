<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LaporanDetailResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'judul'       => $this->judul,
            'isi_laporan' => $this->isi_laporan,
            'lokasi'      => $this->lokasi,
            'foto'        => $this->foto ? asset('storage/' . $this->foto) : null,
            'status'      => $this->status,
            'tanggal'     => $this->created_at->format('d F Y H:i'),
            'kategori'    => $this->kategori->nama_kategori ?? '-',

            // Nama pelapor saja (tidak alamat, NIK, dll)
            'pelapor'     => [
                'nama' => $this->pelapor->nama ?? '-',
            ],

            // Daftar tanggapan + nama petugas
            'tanggapan'   => $this->tanggapan->map(function ($tanggapan) {
                return [
                    'isi'       => $tanggapan->isi_tanggapan,
                    'tanggal'   => $tanggapan->created_at->format('d F Y H:i'),
                    'petugas'   => $tanggapan->petugas->name ?? '-',
                ];
            }),
        ];
    }
}