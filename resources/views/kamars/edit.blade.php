@extends('layouts.app')

@section('title', 'Edit Kamar - Si-Kost')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('kamars.index') }}" class="btn btn-light me-3 text-muted">← Kembali</a>
                <h3 class="fw-bold mb-0">Edit Data Kamar</h3>
            </div>

            <div class="card card-custom p-4">
                <form action="{{ route('kamars.update', $kamar->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Nomor Kamar</label>
                            <input type="text" name="nomor_kamar" class="form-control form-control-lg bg-light border-0" value="{{ $kamar->nomor_kamar }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Lantai</label>
                            <input type="number" name="lantai" class="form-control form-control-lg bg-light border-0" value="{{ $kamar->lantai }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small">Harga per Bulan (Rp)</label>
                        <input type="number" name="harga_per_bulan" class="form-control form-control-lg bg-light border-0" value="{{ $kamar->harga_per_bulan }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small">Status</label>
                        <select name="status" class="form-select form-control-lg bg-light border-0">
                            <option value="Tersedia" {{ $kamar->status == 'Tersedia' ? 'selected' : '' }}>Tersedia (Kosong)</option>
                            <option value="Terisi" {{ $kamar->status == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" style="background: var(--primary-color); border: none;">Update Data</button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection