@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-gray-500 text-sm">Total Laporan</div>
                <div class="text-3xl font-bold">{{ $totalLaporan }}</div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-gray-500 text-sm">Laporan Bulan Ini</div>
                <div class="text-3xl font-bold">{{ $totalLaporanBulanIni }}</div>
            </div>

            @foreach ($laporanPerStatus as $status)
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm">{{ $status->status }}</div>
                    <div class="text-3xl font-bold">{{ $status->total }}</div>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold">Laporan Terbaru</h2>
            </div>

            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelapor
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($laporanTerbaru as $laporan)
                        <tr>
                            <td class="px-6 py-4">
                                <a href="{{ route('laporans.show', $laporan) }}" class="text-blue-600 hover:text-blue-900">
                                    {{ $laporan->judul_laporan }}
                                </a>
                            </td>
                            <td class="px-6 py-4">{{ $laporan->kategori->nama_kategori }}</td>
                            <td class="px-6 py-4">{{ $laporan->pelapor->nama }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if ($laporan->status == 'Diajukan') bg-yellow-100 text-yellow-800
                            @elseif($laporan->status == 'Diproses') bg-blue-100 text-blue-800
                            @elseif($laporan->status == 'Selesai') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                                    {{ $laporan->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ $laporan->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-6 py-4">
                {{ $laporanTerbaru->links() }}
            </div>
        </div>
    </div>
@endsection
