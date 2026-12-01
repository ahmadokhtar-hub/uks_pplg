@extends('layouts.app')

@section('content')
<div class="form-box">
    <h2 class="form-judul">Edit Obat</h2>

    <form action="/obat/{{ $obat->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Obat</label>
        <input type="text" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}">

        <label>Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori', $obat->kategori) }}">

        <label>Jumlah Stok</label>
        <input type="number" name="jumlah_stok" value="{{ old('jumlah_stok', $obat->jumlah_stok) }}">

        <label>Satuan</label>
        <input type="text" name="satuan" value="{{ old('satuan', $obat->satuan) }}">

        <label>Tanggal Kadaluarsa</label>
        <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa) }}">

        <div class="tombol">
            <button class="btn biru">Update</button>
            <a href="/obat" class="btn merah">Batal</a>
        </div>
    </form>
</div>
@endsection
