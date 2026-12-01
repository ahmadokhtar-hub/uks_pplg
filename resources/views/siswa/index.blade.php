@extends('layouts.app')

@section('content')
<div class="judul">
    <h2>Data Siswa</h2>
    <a href="/siswa/create" class="btn biru">+ Tambah Siswa</a>
</div>

<table>
    <tr>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Jurusan</th>
        <th>Jenis Kelamin</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>
    @foreach($siswas as $s)
    <tr>
        <td>{{ $s->nama }}</td>
        <td>{{ $s->kelas }}</td>
        <td>{{ $s->jurusan }}</td>
        <td>{{ $s->jenis_kelamin }}</td>
        <td>{{ $s->no_hp }}</td>
        <td>
            <div class="aksi">
                <a href="/siswa/{{ $s->id }}" class="btn hijau">Lihat</a>
                <a href="/siswa/{{ $s->id }}/edit" class="btn kuning">Edit</a>
                <form action="/siswa/{{ $s->id }}" method="POST">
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
