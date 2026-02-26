<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TanggapanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'isi_tanggapan' => 'required|string',
            'laporan_id' => 'required|exists:laporans,id'
        ];
    }
}
