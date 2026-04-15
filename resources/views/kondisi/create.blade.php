@extends('layouts.app')

@section('title', 'Tambah Kondisi')

@section('content')

<style>
    .form-header-green {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 28px 32px;
        border-radius: 12px;
        margin-bottom: 28px;
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-header-green h2 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .form-label {
        color: #374151;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .btn-submit-green {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        color: white;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-submit-green:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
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
    <div class="form-header-green">
        <div>
            <h2>
                <i class="fas fa-plus-circle"></i>
                Tambah Kondisi Baru
            </h2>
        </div>
        <a href="{{ route('kondisi.index') }}" class="btn-back">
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
            <form action="{{ route('kondisi.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label" for="nama_kondisi">
                        <i class="fas fa-check-circle" style="color: #10b981; margin-right: 6px;"></i>
                        Nama Kondisi
                    </label>
                    <input type="text"
                           id="nama_kondisi"
                           name="nama_kondisi"
                           value="{{ old('nama_kondisi') }}"
                           class="form-control @error('nama_kondisi') is-invalid @enderror"
                           placeholder="Contoh: Baik, Rusak, Maintenance, Dipinjam"
                           style="border-radius: 8px; padding: 10px 14px; border: 1px solid #d1d5db;"
                           required>
                    @error('nama_kondisi')
                        <div class="invalid-feedback d-block" style="color: #ef4444;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-submit-green">
                        <i class="fas fa-save" style="margin-right: 6px;"></i>Simpan Kondisi
                    </button>
                    <a href="{{ route('kondisi.index') }}"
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
