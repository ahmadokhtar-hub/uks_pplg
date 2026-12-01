@extends('layouts.app')

@section('content')
<div class="judul">
    <h2>Data Kunjungan</h2>
    <div class="tombol">
        <a href="{{ route('kunjungan.export-pdf') }}" class="btn hijau">Export PDF</a>
        <a href="/kunjungan/create" class="btn biru">+ Tambah Kunjungan</a>
    </div>
</div>

<table>
    <tr>
        <th>Tanggal</th>
        <th>Siswa</th>
        <th>Keluhan</th>
        <th>Obat</th>
        <th>Jumlah</th>
        <th>Aksi</th>
    </tr>
    @foreach($kunjungans as $k)
    <tr>
        <td>{{ $k->tanggal_kunjungan }}</td>
        <td>{{ $k->siswa->nama }}</td>
        <td>{{ $k->keluhan }}</td>
        <td>{{ $k->obat->nama_obat }}</td>
        <td>{{ $k->jumlah_obat }}</td>
        <td>
            <div class="aksi">
                <a href="/kunjungan/{{ $k->id }}" class="btn hijau">Lihat</a>
                <a href="/kunjungan/{{ $k->id }}/edit" class="btn kuning">Edit</a>
                <form action="/kunjungan/{{ $k->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn merah" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </div>
        </td>
    </tr>
    @endforeach
</table>
@endsection
