<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\Kamar;
use Illuminate\Http\Request;

class PenghuniController extends Controller
{
    // 1. Daftar Penghuni
    public function index()
    {
        $penghunis = Penghuni::with('kamar')->latest()->get();
        return view('penghunis.index', compact('penghunis'));
    }

    // 2. Form Tambah (Disini kita panggil data kamar yg kosong saja)
    public function create()
    {
        // Hanya ambil kamar yang statusnya 'Tersedia'
        $kamars = Kamar::where('status', 'Tersedia')->orderBy('nomor_kamar')->get();
        return view('penghunis.create', compact('kamars'));
    }

    // 3. Simpan Data
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'no_hp' => 'required',
            'kamar_id' => 'required', // Wajib pilih kamar
            'tanggal_masuk' => 'required|date',
        ]);

        // Simpan Penghuni
        Penghuni::create($request->all());

        // UPDATE STATUS KAMAR JADI 'TERISI'
        $kamar = Kamar::find($request->kamar_id);
        $kamar->update(['status' => 'Terisi']);

        return redirect()->route('penghunis.index')->with('success', 'Penghuni baru berhasil check-in!');
    }

    // 4. Hapus Data (Checkout)
    public function destroy(Penghuni $penghuni)
    {
        // KEMBALIKAN STATUS KAMAR JADI 'TERSEDIA' SEBELUM DIHAPUS
        $penghuni->kamar->update(['status' => 'Tersedia']);
        
        $penghuni->delete();

        return redirect()->route('penghunis.index')->with('success', 'Penghuni berhasil checkout & data dihapus.');
    }
}