@extends('layouts.app')

@section('content')
<div class="judul">
    <h2>Data Obat</h2>
    <a href="/obat/create" class="btn biru">+ Tambah Obat</a>
</div>

<table>
    <tr>
        <th>Nama Obat</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th>Satuan</th>
        <th>Kadaluarsa</th>
        <th>Aksi</th>
    </tr>
    @foreach($obats as $o)
    <tr>
        <td>{{ $o->nama_obat }}</td>
        <td>{{ $o->kategori }}</td>
        <td>{{ $o->jumlah_stok }}</td>
        <td>{{ $o->satuan }}</td>
        <td>{{ $o->tanggal_kadaluarsa }}</td>
        <td>
            <div class="aksi">
                <a href="/obat/{{ $o->id }}" class="btn hijau">Lihat</a>
                <a href="/obat/{{ $o->id }}/edit" class="btn kuning">Edit</a>
                <form action="/obat/{{ $o->id }}" method="POST">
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
