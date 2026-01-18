@extends('layouts.app')

@section('title', 'Tambah Kamar - Si-Kost')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('kamars.index') }}" class="btn btn-light me-3 text-muted">← Kembali</a>
                <h3 class="fw-bold mb-0">Tambah Kamar Baru</h3>
            </div>

            <div class="card card-custom p-4">
                <form action="{{ route('kamars.store') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Nomor Kamar</label>
                            <input type="text" name="nomor_kamar" class="form-control form-control-lg bg-light border-0" placeholder="Contoh: A-01" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Lantai</label>
                            <input type="number" name="lantai" class="form-control form-control-lg bg-light border-0" value="1" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small">Harga per Bulan (Rp)</label>
                        <input type="number" name="harga_per_bulan" class="form-control form-control-lg bg-light border-0" placeholder="Contoh: 800000" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small">Status Awal</label>
                        <select name="status" class="form-select form-control-lg bg-light border-0">
                            <option value="Tersedia">Tersedia (Kosong)</option>
                            <option value="Terisi">Terisi</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" style="background: var(--primary-color); border: none;">Simpan Kamar</button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection