@extends('layouts.app')

@section('title', 'Daftar Penghuni - Si-Kost')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Penghuni Kost</h2>
        <a href="{{ route('penghunis.create') }}" class="btn btn-primary shadow-sm px-4" style="background: var(--primary-color); border: none;">
            + Check-in Baru
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px;">
            ✅ {{ $message }}
        </div>
    @endif

    <div class="row">
        @foreach($penghunis as $p)
        <div class="col-md-4 mb-4">
            <div class="card card-custom h-100 p-3 position-relative overflow-hidden">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: var(--primary-color); opacity: 0.1; border-radius: 50%;"></div>

                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold me-3 shadow-sm" 
                         style="width: 50px; height: 50px; background: linear-gradient(135deg, #6a11cb, #2575fc); font-size: 20px;">
                        {{ substr($p->nama_lengkap, 0, 1) }}
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">{{ $p->nama_lengkap }}</h5>
                        <small class="text-muted">{{ $p->no_hp }}</small>
                    </div>
                </div>

                <div class="border-top pt-3 mt-2">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Kamar Huni</span>
                        <span class="badge bg-primary rounded-pill">{{ $p->kamar->nomor_kamar }}</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2 align-items-center">
                        <span class="text-muted small">Jatuh Tempo</span>
                        <div class="d-flex align-items-center text-danger fw-bold small">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            Tgl {{ \Carbon\Carbon::parse($p->tanggal_masuk)->format('d') }}
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small">Sejak</span>
                        <span class="fw-semibold small text-dark">{{ \Carbon\Carbon::parse($p->tanggal_masuk)->format('d M Y') }}</span>
                    </div>
                    
                    <form action="{{ route('penghunis.destroy', $p->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-pill" onclick="return confirm('Yakin penghuni ini mau checkout?')">
                            Checkout / Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
        @if($penghunis->isEmpty())
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="150" style="opacity: 0.5">
                <p class="text-muted mt-3">Belum ada penghuni. Kamar masih kosong melompong.</p>
            </div>
        @endif
    </div>
</div>
@endsection