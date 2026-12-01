<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        $obat = Obat::find($request->obat_id);

        if ($obat->jumlah_stok < $request->jumlah_obat) {
            return back()->withInput()->withErrors([
                'jumlah_obat' => "Stok {$obat->nama_obat} tidak cukup (sisa {$obat->jumlah_stok} {$obat->satuan}).",
            ]);
        }

        DB::transaction(function () use ($request, $obat) {
            Kunjungan::create($request->all());
            $obat->decrement('jumlah_stok', $request->jumlah_obat);
        });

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

        $obatBaru = Obat::find($request->obat_id);

        // Stok yang tersedia = stok sekarang + jumlah lama (jika obat yang sama)
        $tersedia = $obatBaru->jumlah_stok;
        if ($kunjungan->obat_id == $obatBaru->id) {
            $tersedia += $kunjungan->jumlah_obat;
        }

        if ($tersedia < $request->jumlah_obat) {
            return back()->withInput()->withErrors([
                'jumlah_obat' => "Stok {$obatBaru->nama_obat} tidak cukup (tersedia {$tersedia} {$obatBaru->satuan}).",
            ]);
        }

        DB::transaction(function () use ($request, $kunjungan, $obatBaru) {
            // Kembalikan stok lama, lalu kurangi dengan jumlah baru
            Obat::where('id', $kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);
            $kunjungan->update($request->all());
            $obatBaru->refresh()->decrement('jumlah_stok', $request->jumlah_obat);
        });

        return redirect('/kunjungan')->with('success', 'Data berhasil diubah');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            // Kembalikan stok obat saat kunjungan dihapus
            Obat::where('id', $kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);
            $kunjungan->delete();
        });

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
