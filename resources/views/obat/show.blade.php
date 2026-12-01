@extends('layouts.app')

@section('content')
<h2 class="form-judul">Detail Obat</h2>

<table class="detail">
        <tr><td>ID</td><td>{{ $obat->id }}</td></tr>
        <tr><td>Nama Obat</td><td>{{ $obat->nama_obat }}</td></tr>
        <tr><td>Kategori</td><td>{{ $obat->kategori }}</td></tr>
        <tr><td>Jumlah Stok</td><td>{{ $obat->jumlah_stok }}</td></tr>
        <tr><td>Satuan</td><td>{{ $obat->satuan }}</td></tr>
        <tr><td>Tanggal Kadaluarsa</td><td>{{ $obat->tanggal_kadaluarsa }}</td></tr>
</table>

<div class="tombol" style="margin-top:20px">
    <a href="/obat/{{ $obat->id }}/edit" class="btn kuning">Edit</a>
    <a href="/obat" class="btn biru">Kembali</a>
</div>
@endsection
