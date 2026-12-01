@extends('layouts.app')

@section('content')
<div class="form-box">
    <h2 class="form-judul">Tambah Obat</h2>

    <form action="/obat" method="POST">
        @csrf

        <label>Nama Obat</label>
        <input type="text" name="nama_obat" value="{{ old('nama_obat') }}">

        <label>Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori') }}">

        <label>Jumlah Stok</label>
        <input type="number" name="jumlah_stok" value="{{ old('jumlah_stok') }}">

        <label>Satuan</label>
        <input type="text" name="satuan" value="{{ old('satuan') }}" placeholder="tablet, pcs, botol">

        <label>Tanggal Kadaluarsa</label>
        <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}">

        <div class="tombol">
            <button class="btn biru">Simpan</button>
            <a href="/obat" class="btn merah">Batal</a>
        </div>
    </form>
</div>
@endsection
