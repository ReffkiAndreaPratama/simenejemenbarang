@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')

<style>
    .form-header-purple {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: white;
        padding: 28px 32px;
        border-radius: 12px;
        margin-bottom: 28px;
        box-shadow: 0 8px 24px rgba(139, 92, 246, 0.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-header-purple h2 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }

    .form-label {
        color: #374151;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .btn-submit-purple {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        border: none;
        color: white;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
    }

    .btn-submit-purple:hover {
        background: linear-gradient(135deg, #7c3aed, #6d28d9);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(139, 92, 246, 0.4);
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
    <div class="form-header-purple">
        <div>
            <h2>
                <i class="fas fa-plus-circle"></i>
                Tambah Kategori Baru
            </h2>
        </div>
        <a href="{{ route('kategori.index') }}" class="btn-back">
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
            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label" for="nama_kategori">
                        <i class="fas fa-tag" style="color: #8b5cf6; margin-right: 6px;"></i>
                        Nama Kategori
                    </label>
                    <input type="text"
                           id="nama_kategori"
                           name="nama_kategori"
                           value="{{ old('nama_kategori') }}"
                           class="form-control @error('nama_kategori') is-invalid @enderror"
                           placeholder="Contoh: Elektronik, Furniture, Perlengkapan Kantor"
                           style="border-radius: 8px; padding: 10px 14px; border: 1px solid #d1d5db;"
                           required>
                    @error('nama_kategori')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label" for="keterangan">
                        <i class="fas fa-align-left" style="color: #8b5cf6; margin-right: 6px;"></i>
                        Keterangan (Opsional)
                    </label>
                    <textarea id="keterangan"
                              name="keterangan"
                              class="form-control @error('keterangan') is-invalid @enderror"
                              rows="4"
                              placeholder="Deskripsi singkat tentang kategori ini..."
                              style="border-radius: 8px; border: 1px solid #d1d5db;">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-submit-purple">
                        <i class="fas fa-save" style="margin-right: 6px;"></i>Simpan Kategori
                    </button>
                    <a href="{{ route('kategori.index') }}"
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
