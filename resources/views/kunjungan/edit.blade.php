@extends('layouts.app')

@section('content')
<div class="form-box">
    <h2 class="form-judul">Edit Kunjungan</h2>

    <form action="/kunjungan/{{ $kunjungan->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Siswa</label>
        <select name="siswa_id">
            @foreach($siswas as $s)
                <option value="{{ $s->id }}"
                    {{ old('siswa_id', $kunjungan->siswa_id) == $s->id ? 'selected' : '' }}>
                    {{ $s->nama }}
                </option>
            @endforeach
        </select>

        <label>Obat</label>
        <select name="obat_id">
            @foreach($obats as $o)
                <option value="{{ $o->id }}"
                    {{ old('obat_id', $kunjungan->obat_id) == $o->id ? 'selected' : '' }}>
                    {{ $o->nama_obat }}
                </option>
            @endforeach
        </select>

        <label>Tanggal Kunjungan</label>
        <input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan) }}">

        <label>Keluhan</label>
        <textarea name="keluhan">{{ old('keluhan', $kunjungan->keluhan) }}</textarea>

        <label>Jumlah Obat</label>
        <input type="number" name="jumlah_obat" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}">

        <div class="tombol">
            <button class="btn biru">Update</button>
            <a href="/kunjungan" class="btn merah">Batal</a>
        </div>
    </form>
</div>
@endsection
