<!DOCTYPE html>
<html>
<head>
    <title>Rekap Laporan Bulanan</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h2>Rekap Laporan Bulanan</h2>

<table>
    <thead>
        <tr>
            <th>Bulan</th>
            <th>Tahun</th>
            <th>Jumlah Masuk</th>
            <th>Diproses</th>
            <th>Selesai</th>
            <th>Ditolak</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rekap as $item)
            <tr>
                <td>{{ $item->bulan }}</td>
                <td>{{ $item->tahun }}</td>
                <td>{{ $item->jumlah_laporan_masuk }}</td>
                <td>{{ $item->jumlah_diproses }}</td>
                <td>{{ $item->jumlah_selesai }}</td>
                <td>{{ $item->jumlah_ditolak }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada data</td></tr>
        @endforelse
    </tbody>
</table>

</body>
</html>