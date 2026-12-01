<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kunjungan UKS</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            color: #222;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #b92b27;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            color: #b92b27;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #b92b27;
            color: #ffffff;
            text-align: left;
            padding: 8px;
            border: 1px solid #b92b27;
        }
        td {
            padding: 7px 8px;
            border: 1px solid #cccccc;
        }
        tr:nth-child(even) td {
            background-color: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Kunjungan UKS</h2>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Tanggal</th>
                <th>Siswa</th>
                <th>Keluhan</th>
                <th>Obat</th>
                <th class="text-center">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kunjungans as $index => $k)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $k->tanggal_kunjungan }}</td>
                    <td>{{ $k->siswa->nama ?? '-' }}</td>
                    <td>{{ $k->keluhan }}</td>
                    <td>{{ $k->obat->nama_obat ?? '-' }}</td>
                    <td class="text-center">{{ $k->jumlah_obat }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data kunjungan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
