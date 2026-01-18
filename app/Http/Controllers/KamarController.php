<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    // 1. Tampilkan Daftar Kamar (READ)
    public function index()
    {
        $kamars = Kamar::all();
        return view('kamars.index', compact('kamars'));
    }

    // 2. Tampilkan Form Tambah (CREATE - View)
    public function create()
    {
        return view('kamars.create');
    }

    // 3. Simpan Data Baru (CREATE - Action)
    public function store(Request $request)
    {
        $request->validate([
            'nomor_kamar' => 'required|unique:kamars',
            'lantai' => 'required|numeric',
            'harga_per_bulan' => 'required|numeric',
        ]);

        Kamar::create($request->all());

        return redirect()->route('kamars.index')
            ->with('success', 'Kamar berhasil ditambahkan, Gan!');
    }

    // 4. Tampilkan Form Edit (UPDATE - View)
    public function edit(Kamar $kamar)
    {
        return view('kamars.edit', compact('kamar'));
    }

    // 5. Update Data (UPDATE - Action)
    public function update(Request $request, Kamar $kamar)
    {
        $request->validate([
            'nomor_kamar' => 'required|unique:kamars,nomor_kamar,'.$kamar->id,
            'lantai' => 'required|numeric',
            'harga_per_bulan' => 'required|numeric',
        ]);

        $kamar->update($request->all());

        return redirect()->route('kamars.index')
            ->with('success', 'Data kamar berhasil diperbarui!');
    }

    // 6. Hapus Data (DELETE)
    public function destroy(Kamar $kamar)
    {
        $kamar->delete();

        return redirect()->route('kamars.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }
}