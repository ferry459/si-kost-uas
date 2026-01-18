@extends('layouts.app')

@section('title', 'Check-in Penghuni - Si-Kost')

@section('content')
<style>
    /* Style Khusus Matrix Kamar */
    .room-radio {
        display: none; /* Sembunyikan radio button asli */
    }

    .room-card-label {
        cursor: pointer;
        transition: all 0.3s;
        border: 2px solid #eee;
        background: white;
    }

    .room-card-label:hover {
        transform: translateY(-5px);
        border-color: #ddd;
    }

    /* Saat Radio Button terpilih (Checked), ubah tampilan label */
    .room-radio:checked + .room-card-label {
        border-color: var(--primary-color);
        background-color: #f3e5f5; /* Ungu muda banget */
        box-shadow: 0 10px 20px rgba(106, 17, 203, 0.2);
    }

    .room-radio:checked + .room-card-label .room-icon {
        color: var(--primary-color);
        transform: scale(1.1);
    }

    .room-radio:checked + .room-card-label .check-indicator {
        display: block !important;
    }
</style>

<div class="container-fluid">
    <form action="{{ route('penghunis.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-4">
                <div class="card card-custom p-4 mb-4">
                    <h4 class="fw-bold mb-4">1. Data Diri</h4>
                    
                    <div class="mb-3">
                        <label class="small text-muted mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control py-2" placeholder="Sesuai KTP" required>
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted mb-1">No. Handphone / WA</label>
                        <input type="text" name="no_hp" class="form-control py-2" placeholder="08xxxxxxxx" required>
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted mb-1">Kota Asal</label>
                        <input type="text" name="asal_kota" class="form-control py-2" placeholder="Contoh: Surabaya">
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted mb-1">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control py-2" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-lg" style="background: var(--primary-color); border: none;">
                    ✅ Simpan & Check-in
                </button>
            </div>

            <div class="col-md-8">
                <div class="card card-custom p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0">2. Pilih Kamar Tersedia</h4>
                        <span class="badge bg-success bg-opacity-10 text-success">{{ $kamars->count() }} Kamar Kosong</span>
                    </div>

                    @if($kamars->isEmpty())
                        <div class="alert alert-warning">
                            Waduh! Semua kamar penuh, Gan. Silakan tambah kamar baru dulu atau hapus penghuni lama.
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($kamars as $kamar)
                            <div class="col-6 col-md-4 col-lg-3">
                                <input type="radio" name="kamar_id" id="room_{{ $kamar->id }}" value="{{ $kamar->id }}" class="room-radio" required>
                                
                                <label for="room_{{ $kamar->id }}" class="card p-3 h-100 text-center room-card-label position-relative border-0 rounded-4">
                                    
                                    <div class="check-indicator position-absolute top-0 end-0 m-2 text-primary" style="display: none;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2zm-1.999 14.413-3.713-3.705L7.7 11.292l2.299 2.295 5.294-5.294 1.414 1.414-6.706 6.706z"/></svg>
                                    </div>

                                    <div class="room-icon mb-2 text-muted transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><path d="M20 9.557V3h-2v2H6V3H4v6.557C2.81 10.25 2 11.525 2 13v4a1 1 0 0 0 1 1h1v4h2v-4h12v4h2v-4h1a1 1 0 0 0 1-1v-4c0-1.475-.81-2.75-2-3.443z"/></svg>
                                    </div>
                                    
                                    <h5 class="fw-bold text-dark mb-1">{{ $kamar->nomor_kamar }}</h5>
                                    <small class="text-muted d-block mb-1">Lantai {{ $kamar->lantai }}</small>
                                    <span class="badge bg-light text-dark border border-1">Rp {{ number_format($kamar->harga_per_bulan/1000, 0) }}k</span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
@endsection