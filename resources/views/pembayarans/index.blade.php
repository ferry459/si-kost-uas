@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Si-Kost')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Riwayat Pembayaran</h2>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary shadow-sm px-4" style="background: var(--primary-color); border: none;">
            + Catat Bayar
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px;">
            💰 {{ $message }}
        </div>
    @endif

    <div class="card card-custom p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 ps-4">Tanggal</th>
                        <th>Penghuni / Kamar</th>
                        <th>Tagihan Bulan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pembayarans as $bayar)
                    <tr>
                        <td class="ps-4 text-muted">{{ \Carbon\Carbon::parse($bayar->tanggal_bayar)->format('d M Y') }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $bayar->penghuni->nama_lengkap }}</div>
                            <small class="text-muted">Kamar {{ $bayar->penghuni->kamar->nomor_kamar ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill px-3">
                                {{ $bayar->bulan_tagihan }}
                            </span>
                        </td>
                        <td class="fw-bold text-success">
                            Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}
                        </td>
                        <td>
                            @if($bayar->keterangan == 'Lunas')
                                <span class="badge bg-success w-100 py-2">LUNAS</span>
                            @else
                                <span class="badge bg-warning text-dark w-100 py-2">DICICIL</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <form action="{{ route('transaksi.destroy', $bayar->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light text-danger rounded-circle p-2" onclick="return confirm('Hapus data pembayaran ini?')" title="Hapus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($pembayarans->isEmpty())
            <div class="text-center py-5">
                <p class="text-muted">Belum ada uang masuk. Semangat nagih, Gan! 😅</p>
            </div>
        @endif
    </div>
</div>
@endsection