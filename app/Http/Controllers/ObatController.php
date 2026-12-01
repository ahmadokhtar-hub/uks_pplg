<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::all();
        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        return view('obat.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat'          => 'required',
            'kategori'           => 'required',
            'jumlah_stok'        => 'required|integer|min:0',
            'satuan'             => 'required',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        Obat::create($request->all());
        return redirect('/obat')->with('success', 'Data berhasil ditambah');
    }

    public function show(Obat $obat)
    {
        return view('obat.show', compact('obat'));
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'nama_obat'          => 'required',
            'kategori'           => 'required',
            'jumlah_stok'        => 'required|integer|min:0',
            'satuan'             => 'required',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        $obat->update($request->all());
        return redirect('/obat')->with('success', 'Data berhasil diubah');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();
        return redirect('/obat')->with('success', 'Data berhasil dihapus');
    }
}
