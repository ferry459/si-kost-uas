<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung Statistik Kamar
        $totalKamar = Kamar::count();
        $kamarTerisi = Kamar::where('status', 'Terisi')->count();
        $kamarKosong = Kamar::where('status', 'Tersedia')->count();

        // 2. Hitung Duit Masuk Bulan Ini
        // Mengambil total 'jumlah_bayar' dimana bulannya adalah bulan sekarang
        $pendapatanBulanIni = Pembayaran::whereMonth('tanggal_bayar', Carbon::now()->month)
                                        ->whereYear('tanggal_bayar', Carbon::now()->year)
                                        ->sum('jumlah_bayar');

        // 3. Ambil 5 Penghuni Terbaru untuk Tabel Preview
        $penghuniTerbaru = Penghuni::with('kamar')->latest()->take(5)->get();

        // Kirim semua variabel ke view
        return view('dashboard', compact(
            'totalKamar', 
            'kamarTerisi', 
            'kamarKosong', 
            'pendapatanBulanIni', 
            'penghuniTerbaru'
        ));
    }
}