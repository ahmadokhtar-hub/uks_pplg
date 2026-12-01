<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::all();
        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        return view('siswa.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required',
            'kelas'         => 'required',
            'jurusan'       => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp'         => 'required|numeric',
        ]);

        Siswa::create($request->all());
        return redirect('/siswa')->with('success', 'Data berhasil ditambah');
    }

    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama'          => 'required',
            'kelas'         => 'required',
            'jurusan'       => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp'         => 'required|numeric',
        ]);

        $siswa->update($request->all());
        return redirect('/siswa')->with('success', 'Data berhasil diubah');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect('/siswa')->with('success', 'Data berhasil dihapus');
    }
}
