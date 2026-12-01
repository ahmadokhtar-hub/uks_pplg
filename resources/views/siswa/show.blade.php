@extends('layouts.app')

@section('content')
<h2 class="form-judul">Detail Siswa</h2>

<table class="detail">
        <tr><td>ID</td><td>{{ $siswa->id }}</td></tr>
        <tr><td>Nama</td><td>{{ $siswa->nama }}</td></tr>
        <tr><td>Kelas</td><td>{{ $siswa->kelas }}</td></tr>
        <tr><td>Jurusan</td><td>{{ $siswa->jurusan }}</td></tr>
        <tr><td>Jenis Kelamin</td><td>{{ $siswa->jenis_kelamin }}</td></tr>
        <tr><td>No HP</td><td>{{ $siswa->no_hp }}</td></tr>
</table>

<div class="tombol" style="margin-top:20px">
    <a href="/siswa/{{ $siswa->id }}/edit" class="btn kuning">Edit</a>
    <a href="/siswa" class="btn biru">Kembali</a>
</div>
@endsection
