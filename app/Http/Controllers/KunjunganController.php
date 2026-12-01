<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index()
    {
        $kunjungans = Kunjungan::with(['siswa', 'obat'])->get();
        return view('kunjungan.index', compact('kunjungans'));
    }

    public function create()
    {
        $siswas = Siswa::all();
        $obats = Obat::all();
        return view('kunjungan.tambah', compact('siswas', 'obats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'          => 'required|exists:siswa,id',
            'obat_id'           => 'required|exists:obat,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan'           => 'required',
            'jumlah_obat'       => 'required|integer|min:1',
        ]);

        Kunjungan::create($request->all());
        return redirect('/kunjungan')->with('success', 'Data berhasil ditambah');
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['siswa', 'obat']);
        return view('kunjungan.show', compact('kunjungan'));
    }

    public function edit(Kunjungan $kunjungan)
    {
        $siswas = Siswa::all();
        $obats = Obat::all();
        return view('kunjungan.edit', compact('kunjungan', 'siswas', 'obats'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $request->validate([
            'siswa_id'          => 'required|exists:siswa,id',
            'obat_id'           => 'required|exists:obat,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan'           => 'required',
            'jumlah_obat'       => 'required|integer|min:1',
        ]);

        $kunjungan->update($request->all());
        return redirect('/kunjungan')->with('success', 'Data berhasil diubah');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();
        return redirect('/kunjungan')->with('success', 'Data berhasil dihapus');
    }

    /**
     * Export data kunjungan ke file PDF.
     */
    public function exportPdf()
    {
        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->get();

        $pdf = Pdf::loadView('kunjungan.pdf', compact('kunjungans'));

        return $pdf->download('laporan-kunjungan.pdf');
    }
}
