@extends('layouts.app')

@section('title', 'Tambah Ruangan')

@section('content')

<style>
    .form-header-cyan {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        color: white;
        padding: 28px 32px;
        border-radius: 12px;
        margin-bottom: 28px;
        box-shadow: 0 8px 24px rgba(6, 182, 212, 0.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-header-cyan h2 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #06b6d4;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
    }

    .form-label {
        color: #374151;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .btn-submit-cyan {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        border: none;
        color: white;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    }

    .btn-submit-cyan:hover {
        background: linear-gradient(135deg, #0891b2, #0e7490);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(6, 182, 212, 0.4);
        color: white;
    }

    .btn-back {
        background: white;
        border: 1px solid #d1d5db;
        color: #6b7280;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: #f3f4f6;
        border-color: #9ca3af;
        transform: translateX(-2px);
    }
</style>

<div class="container-fluid">
    <!-- HEADER -->
    <div class="form-header-cyan">
        <div>
            <h2>
                <i class="fas fa-plus-circle"></i>
                Tambah Ruangan Baru
            </h2>
        </div>
        <a href="{{ route('ruangan.index') }}" class="btn-back">
            <i class="fas fa-arrow-left" style="margin-right: 6px;"></i>Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
            <strong>Error!</strong> {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-lg border-0" style="border-radius: 12px; max-width: 600px;">
        <div class="card-body p-4">
            <form action="{{ route('ruangan.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label" for="nama_ruangan">
                        <i class="fas fa-door-open" style="color: #06b6d4; margin-right: 6px;"></i>
                        Nama Ruangan
                    </label>
                    <input type="text"
                           id="nama_ruangan"
                           name="nama_ruangan"
                           value="{{ old('nama_ruangan') }}"
                           class="form-control @error('nama_ruangan') is-invalid @enderror"
                           placeholder="Contoh: Ruang Studio 1, Ruang Rapat, Kantor Direktur"
                           style="border-radius: 8px; padding: 10px 14px; border: 1px solid #d1d5db;"
                           required>
                    @error('nama_ruangan')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label" for="keterangan">
                        <i class="fas fa-align-left" style="color: #06b6d4; margin-right: 6px;"></i>
                        Keterangan (Opsional)
                    </label>
                    <textarea id="keterangan"
                              name="keterangan"
                              class="form-control @error('keterangan') is-invalid @enderror"
                              rows="4"
                              placeholder="Deskripsi singkat tentang ruangan ini..."
                              style="border-radius: 8px; border: 1px solid #d1d5db;">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-submit-cyan">
                        <i class="fas fa-save" style="margin-right: 6px;"></i>Simpan Ruangan
                    </button>
                    <a href="{{ route('ruangan.index') }}"
                       class="btn btn-outline-secondary"
                       style="border-radius: 8px; padding: 10px 20px; font-weight: 600;">
                        <i class="fas fa-times" style="margin-right: 6px;"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
