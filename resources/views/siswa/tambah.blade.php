@extends('layouts.app')

@section('content')
<div class="form-box">
    <h2 class="form-judul">Tambah Siswa</h2>

    <form action="/siswa" method="POST">
        @csrf

        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama') }}">

        <label>Kelas</label>
        <input type="text" name="kelas" value="{{ old('kelas') }}">

        <label>Jurusan</label>
        <input type="text" name="jurusan" value="{{ old('jurusan') }}">

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin">
            <option value="">-- Pilih --</option>
            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <label>No HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp') }}">

        <div class="tombol">
            <button class="btn biru">Simpan</button>
            <a href="/siswa" class="btn merah">Batal</a>
        </div>
    </form>
</div>
@endsection
