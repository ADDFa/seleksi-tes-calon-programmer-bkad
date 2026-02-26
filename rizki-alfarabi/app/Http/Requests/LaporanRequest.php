<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul_laporan' => 'required|string|max:200',
            'isi_laporan' => 'required|string',
            'tanggal_kejadian' => 'required|date',
            'lokasi_kejadian' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_laporans,id',
            'pelapor_id' => 'required|exists:pelapors,id',
            'status' => 'sometimes|in:Diajukan,Diproses,Selesai,Ditolak'
        ];
    }
}
