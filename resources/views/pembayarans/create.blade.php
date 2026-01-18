@extends('layouts.app')

@section('title', 'Catat Pembayaran - Si-Kost')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('transaksi.index') }}" class="btn btn-light me-3 text-muted">← Batal</a>
                <h3 class="fw-bold mb-0">Input Pembayaran</h3>
            </div>

            <div class="card card-custom p-4">
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label text-muted small">Pilih Penghuni</label>
                        <select name="penghuni_id" id="selectPenghuni" class="form-select form-control-lg bg-light border-0" required onchange="updateInfo()">
                            <option value="" selected disabled>-- Siapa yang bayar? --</option>
                            @foreach($penghunis as $p)
                                <option value="{{ $p->id }}" 
                                        data-kamar="{{ $p->kamar->nomor_kamar }}" 
                                        data-harga="{{ $p->kamar->harga_per_bulan }}">
                                    {{ $p->nama_lengkap }} (Kamar {{ $p->kamar->nomor_kamar }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="infoBox" class="alert alert-primary d-none align-items-center" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-info-circle-fill me-3 flex-shrink-0" viewBox="0 0 16 16">
                            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                        </svg>
                        <div>
                            Tagihan Kamar <strong id="kamarLabel">-</strong> adalah: <br>
                            <span class="fs-5 fw-bold">Rp <span id="hargaLabel">0</span></span> / bulan
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Untuk Bulan</label>
                            <input type="month" name="bulan_plain" id="bulanPicker" class="form-control form-control-lg bg-light border-0" required onchange="formatBulan()">
                            <input type="hidden" name="bulan_tagihan" id="bulanText">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Tanggal Bayar</label>
                            <input type="date" name="tanggal_bayar" class="form-control form-control-lg bg-light border-0" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small">Jumlah Uang Diterima (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light fw-bold text-muted">Rp</span>
                            <input type="number" name="jumlah_bayar" id="inputBayar" class="form-control form-control-lg bg-light border-0" placeholder="0" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small">Status Pembayaran</label>
                        <select name="keterangan" class="form-select form-control-lg bg-light border-0">
                            <option value="Lunas">✅ Lunas</option>
                            <option value="Dicicil">⏳ Dicicil (Belum Lunas)</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-lg" style="background: var(--primary-color); border: none;">
                        Simpan Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateInfo() {
        // Ambil elemen dropdown
        var select = document.getElementById("selectPenghuni");
        var selectedOption = select.options[select.selectedIndex];
        
        // Ambil data dari atribut 'data-'
        var nomorKamar = selectedOption.getAttribute('data-kamar');
        var harga = selectedOption.getAttribute('data-harga');
        
        // Tampilkan Box Info
        document.getElementById("infoBox").classList.remove('d-none');
        document.getElementById("infoBox").classList.add('d-flex');
        
        // Isi teks
        document.getElementById("kamarLabel").innerText = nomorKamar;
        document.getElementById("hargaLabel").innerText = new Intl.NumberFormat('id-ID').format(harga);
        
        // Auto-fill jumlah bayar (opsional, biar cepat)
        document.getElementById("inputBayar").value = harga;
    }

    function formatBulan() {
        // Ubah format "2026-01" jadi "Januari 2026" biar enak dibaca di tabel
        var date = new Date(document.getElementById("bulanPicker").value + "-01");
        var options = { month: 'long', year: 'numeric' };
        document.getElementById("bulanText").value = date.toLocaleDateString('id-ID', options);
    }
</script>
@endsection