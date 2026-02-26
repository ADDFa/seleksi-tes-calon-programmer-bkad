<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LaporanDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul_laporan' => $this->judul_laporan,
            'isi_laporan' => $this->isi_laporan,
            'tanggal_kejadian' => $this->tanggal_kejadian->format('d-m-Y'),
            'lokasi_kejadian' => $this->lokasi_kejadian,
            'status' => $this->status,
            'kategori' => [
                'id' => $this->kategori->id,
                'nama' => $this->kategori->nama_kategori
            ],
            'pelapor' => new PelaporResource($this->pelapor),
            'tanggapans' => TanggapanResource::collection($this->tanggapans),
            'created_at' => $this->created_at->format('d-m-Y H:i'),
            'updated_at' => $this->updated_at->format('d-m-Y H:i')
        ];
    }
}
