<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        // Ambil data pembayaran urut dari yang terbaru
        $pembayarans = Pembayaran::with('penghuni.kamar')->latest('tanggal_bayar')->get();
        return view('pembayarans.index', compact('pembayarans'));
    }

    public function create()
    {
        // Ambil data penghuni untuk dropdown pilihan
        $penghunis = Penghuni::with('kamar')->get();
        return view('pembayarans.create', compact('penghunis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penghuni_id' => 'required',
            'tanggal_bayar' => 'required|date',
            'bulan_tagihan' => 'required', 
            'jumlah_bayar' => 'required|numeric',
            'keterangan' => 'required'
        ]);
        Pembayaran::create($request->except(['bulan_plain']));

        return redirect()->route('transaksi.index')
            ->with('success', 'Alhamdulillah! Pembayaran berhasil dicatat.');
    }

    public function destroy($id)
    {
        Pembayaran::find($id)->delete();
        return redirect()->route('transaksi.index')->with('success', 'Data pembayaran dihapus.');
    }
}