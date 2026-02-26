<?php

namespace App\Http\Controllers;

use App\Models\Tanggapan;
use App\Models\Laporan;
use App\Http\Requests\TanggapanRequest;
use Illuminate\Support\Facades\Auth;

class TanggapanController extends Controller
{
    public function store(TanggapanRequest $request)
    {
        $this->authorize('create', Tanggapan::class);

        $data = $request->validated();
        $data['user_id'] = Auth::id();

        Tanggapan::create($data);

        return redirect()->back()
            ->with('success', 'Tanggapan berhasil ditambahkan.');
    }

    public function update(TanggapanRequest $request, Tanggapan $tanggapan)
    {
        $this->authorize('update', $tanggapan);

        $tanggapan->update($request->validated());

        return redirect()->back()
            ->with('success', 'Tanggapan berhasil diperbarui.');
    }

    public function destroy(Tanggapan $tanggapan)
    {
        $this->authorize('delete', $tanggapan);

        $tanggapan->delete();

        return redirect()->back()
            ->with('success', 'Tanggapan berhasil dihapus.');
    }
}
