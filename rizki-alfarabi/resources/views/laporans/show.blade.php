@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
    <div class="max-w-7xl mx-auto px-4">
        <div class="mb-6">
            <a href="{{ route('laporans.index') }}" class="text-blue-600 hover:text-blue-800">
                ← Kembali ke Daftar Laporan
            </a>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h1 class="text-xl font-bold">Detail Laporan</h1>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h2 class="text-lg font-semibold mb-4">Informasi Laporan</h2>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-600">Judul Laporan</label>
                            <p class="mt-1">{{ $laporan->judul_laporan }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-600">Kategori</label>
                            <p class="mt-1">{{ $laporan->kategori->nama_kategori }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-600">Tanggal Kejadian</label>
                            <p class="mt-1">{{ $laporan->tanggal_kejadian->format('d/m/Y') }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-600">Lokasi Kejadian</label>
                            <p class="mt-1">{{ $laporan->lokasi_kejadian }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-600">Status</label>
                            <p class="mt-1">
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if ($laporan->status == 'Diajukan') bg-yellow-100 text-yellow-800
                                @elseif($laporan->status == 'Diproses') bg-blue-100 text-blue-800
                                @elseif($laporan->status == 'Selesai') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                    {{ $laporan->status }}
                                </span>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-600">Isi Laporan</label>
                            <p class="mt-1 whitespace-pre-line">{{ $laporan->isi_laporan }}</p>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold mb-4">Informasi Pelapor</h2>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-600">Nama</label>
                            <p class="mt-1">{{ $laporan->pelapor->nama }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-600">Email</label>
                            <p class="mt-1">{{ $laporan->pelapor->email }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-600">No. Telepon</label>
                            <p class="mt-1">{{ $laporan->pelapor->no_telepon ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tanggapan Section -->
        <div class="bg-white rounded-lg shadow overflow-hidden mt-6">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold">Tanggapan ({{ $laporan->tanggapans->count() }})</h2>
            </div>

            <div class="p-6">
                @can('create', App\Models\Tanggapan::class)
                    <form method="POST" action="{{ route('tanggapans.store') }}" class="mb-6">
                        @csrf
                        <input type="hidden" name="laporan_id" value="{{ $laporan->id }}">

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-600 mb-2">Tambah Tanggapan</label>
                            <textarea name="isi_tanggapan" rows="3" class="w-full border-gray-300 rounded-md shadow-sm"
                                placeholder="Masukkan tanggapan..." required></textarea>
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            Kirim Tanggapan
                        </button>
                    </form>
                @endcan

                <div class="space-y-4">
                    @forelse($laporan->tanggapans as $tanggapan)
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-semibold">{{ $tanggapan->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $tanggapan->created_at->format('d/m/Y H:i') }}</p>
                                </div>

                                @can('delete', $tanggapan)
                                    <form method="POST" action="{{ route('tanggapans.destroy', $tanggapan) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm"
                                            onclick="return confirm('Hapus tanggapan ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                @endcan
                            </div>

                            <p class="mt-2 whitespace-pre-line">{{ $tanggapan->isi_tanggapan }}</p>

                            @can('update', $tanggapan)
                                <button onclick="editTanggapan({{ $tanggapan->id }})"
                                    class="text-blue-600 hover:text-blue-800 text-sm mt-2">
                                    Edit
                                </button>

                                <!-- Form Edit (hidden by default) -->
                                <form id="edit-form-{{ $tanggapan->id }}" method="POST"
                                    action="{{ route('tanggapans.update', $tanggapan) }}" class="hidden mt-3">
                                    @csrf
                                    @method('PUT')
                                    <textarea name="isi_tanggapan" rows="2" class="w-full border-gray-300 rounded-md shadow-sm">{{ $tanggapan->isi_tanggapan }}</textarea>
                                    <div class="mt-2">
                                        <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded-md text-sm">
                                            Simpan
                                        </button>
                                        <button type="button" onclick="cancelEdit({{ $tanggapan->id }})"
                                            class="bg-gray-500 text-white px-3 py-1 rounded-md text-sm">
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            @endcan
                        </div>
                    @empty
                        <p class="text-gray-500 text-center">Belum ada tanggapan</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function editTanggapan(id) {
                document.getElementById('edit-form-' + id).classList.remove('hidden');
            }

            function cancelEdit(id) {
                document.getElementById('edit-form-' + id).classList.add('hidden');
            }
        </script>
    @endpush
@endsection
