@extends('layouts.app')

@section('content')
<div class="form-box">
    <h2 class="form-judul">Edit Siswa</h2>

    <form action="/siswa/{{ $siswa->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}">

        <label>Kelas</label>
        <input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas) }}">

        <label>Jurusan</label>
        <input type="text" name="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}">

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin">
            <option value="Laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <label>No HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}">

        <div class="tombol">
            <button class="btn biru">Update</button>
            <a href="/siswa" class="btn merah">Batal</a>
        </div>
    </form>
</div>
@endsection
