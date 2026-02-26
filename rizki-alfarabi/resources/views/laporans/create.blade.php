@extends('layouts.app')

@section('title', 'Buat Laporan Baru')

@section('content')
    <div class="max-w-3xl mx-auto px-4">
        <div class="mb-6">
            <a href="{{ route('laporans.index') }}" class="text-blue-600 hover:text-blue-800">
                ← Kembali
            </a>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h1 class="text-xl font-bold">Buat Laporan Baru</h1>
            </div>

            <form method="POST" action="{{ route('laporans.store') }}" class="p-6">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul Laporan</label>
                    <input type="text" name="judul_laporan" value="{{ old('judul_laporan') }}"
                        class="w-full border-gray-300 rounded-md shadow-sm @error('judul_laporan') border-red-500 @enderror">
                    @error('judul_laporan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="kategori_id"
                        class="w-full border-gray-300 rounded-md shadow-sm @error('kategori_id') border-red-500 @enderror">
                        <option value="">Pilih Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pelapor</label>
                    <select name="pelapor_id"
                        class="w-full border-gray-300 rounded-md shadow-sm @error('pelapor_id') border-red-500 @enderror">
                        <option value="">Pilih Pelapor</option>
                        @foreach ($pelapors as $pelapor)
                            <option value="{{ $pelapor->id }}" {{ old('pelapor_id') == $pelapor->id ? 'selected' : '' }}>
                                {{ $pelapor->nama }} - {{ $pelapor->email }}
                            </option>
                        @endforeach
                    </select>
                    @error('pelapor_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kejadian</label>
                    <input type="date" name="tanggal_kejadian" value="{{ old('tanggal_kejadian') }}"
                        class="w-full border-gray-300 rounded-md shadow-sm @error('tanggal_kejadian') border-red-500 @enderror">
                    @error('tanggal_kejadian')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Kejadian</label>
                    <input type="text" name="lokasi_kejadian" value="{{ old('lokasi_kejadian') }}"
                        class="w-full border-gray-300 rounded-md shadow-sm @error('lokasi_kejadian') border-red-500 @enderror">
                    @error('lokasi_kejadian')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Isi Laporan</label>
                    <textarea name="isi_laporan" rows="5"
                        class="w-full border-gray-300 rounded-md shadow-sm @error('isi_laporan') border-red-500 @enderror">{{ old('isi_laporan') }}</textarea>
                    @error('isi_laporan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                        Simpan Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
