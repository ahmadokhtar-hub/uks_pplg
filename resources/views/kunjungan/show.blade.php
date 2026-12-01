@extends('layouts.app')

@section('content')
<h2 class="form-judul">Detail Kunjungan</h2>

<table class="detail">
        <tr><td>ID</td><td>{{ $kunjungan->id }}</td></tr>
        <tr><td>Tanggal Kunjungan</td><td>{{ $kunjungan->tanggal_kunjungan }}</td></tr>
        <tr><td>ID Siswa</td><td>{{ $kunjungan->siswa_id }}</td></tr>
        <tr><td>Nama Siswa</td><td>{{ $kunjungan->siswa->nama }}</td></tr>
        <tr><td>Keluhan</td><td>{{ $kunjungan->keluhan }}</td></tr>
        <tr><td>ID Obat</td><td>{{ $kunjungan->obat_id }}</td></tr>
        <tr><td>Nama Obat</td><td>{{ $kunjungan->obat->nama_obat }}</td></tr>
        <tr><td>Jumlah Obat</td><td>{{ $kunjungan->jumlah_obat }}</td></tr>
</table>

<div class="tombol" style="margin-top:20px">
    <a href="/kunjungan/{{ $kunjungan->id }}/edit" class="btn kuning">Edit</a>
    <a href="/kunjungan" class="btn biru">Kembali</a>
</div>
@endsection
