@extends('layouts.app')

@section('title', 'Data Kamar - Si-Kost')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Data Kamar</h2>
        <a href="{{ route('kamars.create') }}" class="btn btn-primary shadow-sm px-4" style="background: var(--primary-color); border: none;">
            + Tambah Kamar
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px;">
            ✅ {{ $message }}
        </div>
    @endif

    <div class="card card-custom p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="py-3">No. Kamar</th>
                        <th>Lantai</th>
                        <th>Harga / Bulan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kamars as $kamar)
                    <tr>
                        <td class="fw-bold text-primary">{{ $kamar->nomor_kamar }}</td>
                        <td>Lantai {{ $kamar->lantai }}</td>
                        <td>Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}</td>
                        <td>
                            @if($kamar->status == 'Tersedia')
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Tersedia</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">Terisi</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <form action="{{ route('kamars.destroy', $kamar->id) }}" method="POST">
                                <a href="{{ route('kamars.edit', $kamar->id) }}" class="btn btn-sm btn-light text-primary me-2">
                                    Edit
                                </a>
                                
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Yakin mau hapus kamar ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($kamars->isEmpty())
            <div class="text-center py-5 text-muted">
                <p>Belum ada data kamar. Yuk tambah dulu!</p>
            </div>
        @endif
    </div>
</div>
@endsection