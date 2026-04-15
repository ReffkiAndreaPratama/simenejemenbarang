@extends('layouts.app')

@section('title', 'Tambah Aset')

@section('content')

<style>
    .form-header-blue {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        padding: 28px 32px;
        border-radius: 12px;
        margin-bottom: 28px;
        box-shadow: 0 8px 24px rgba(59, 130, 246, 0.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-header-blue h2 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-label {
        color: #374151;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .btn-submit-blue {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border: none;
        color: white;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-submit-blue:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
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
    <div class="form-header-blue">
        <div>
            <h2>
                <i class="fas fa-plus-circle"></i>
                Tambah Data Aset Baru
            </h2>
        </div>
        <a href="{{ route('aset.index') }}" class="btn-back">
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

    <div class="card shadow-lg border-0" style="border-radius: 12px;">
        <div class="card-body p-4">
            <form action="{{ route('aset.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            <i class="fas fa-image" style="color: #3b82f6; margin-right: 6px;"></i>
                            Foto Aset
                        </label>
                        <input type="file"
                               name="foto"
                               class="form-control @error('foto') is-invalid @enderror"
                               accept="image/*"
                               style="border-radius: 8px; padding: 8px 12px; border: 1px solid #d1d5db;">
                        <small class="text-muted">Format: JPG, PNG (Maksimal 2MB)</small>
                        @error('foto')
                            <div class="invalid-feedback d-block" style="color: #ef4444;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            <i class="fas fa-box" style="color: #3b82f6; margin-right: 6px;"></i>
                            Barang <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="barang_id"
                                class="form-select @error('barang_id') is-invalid @enderror"
                                style="border-radius: 8px; border: 1px solid #d1d5db; padding: 8px 12px;"
                                required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $b)
                                <option value="{{ $b->id }}" {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <div class="invalid-feedback d-block" style="color: #ef4444;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            <i class="fas fa-door-open" style="color: #3b82f6; margin-right: 6px;"></i>
                            Ruangan <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="ruangan_id"
                                class="form-select @error('ruangan_id') is-invalid @enderror"
                                style="border-radius: 8px; border: 1px solid #d1d5db; padding: 8px 12px;"
                                required>
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach($ruangan as $r)
                                <option value="{{ $r->id }}" {{ old('ruangan_id') == $r->id ? 'selected' : '' }}>
                                    {{ $r->nama_ruangan }}
                                </option>
                            @endforeach
                        </select>
                        @error('ruangan_id')
                            <div class="invalid-feedback d-block" style="color: #ef4444;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            <i class="fas fa-check-circle" style="color: #3b82f6; margin-right: 6px;"></i>
                            Kondisi <span style="color: #ef4444;">*</span>
                        </label>
                        <select name="kondisi_id"
                                class="form-select @error('kondisi_id') is-invalid @enderror"
                                style="border-radius: 8px; border: 1px solid #d1d5db; padding: 8px 12px;"
                                required>
                            <option value="">-- Pilih Kondisi --</option>
                            @foreach($kondisi as $k)
                                <option value="{{ $k->id }}" {{ old('kondisi_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kondisi }}
                                </option>
                            @endforeach
                        </select>
                        @error('kondisi_id')
                            <div class="invalid-feedback d-block" style="color: #ef4444;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            <i class="fas fa-tag" style="color: #3b82f6; margin-right: 6px;"></i>
                            Status
                        </label>
                        <select name="status"
                                class="form-select"
                                style="border-radius: 8px; border: 1px solid #d1d5db; padding: 8px 12px;">
                            <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="rusak" {{ old('status') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                            <option value="dipinjam" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            <i class="fas fa-calendar" style="color: #3b82f6; margin-right: 6px;"></i>
                            Tanggal Perolehan <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="date"
                               name="tanggal_perolehan"
                               value="{{ old('tanggal_perolehan') }}"
                               class="form-control @error('tanggal_perolehan') is-invalid @enderror"
                               style="border-radius: 8px; padding: 8px 12px; border: 1px solid #d1d5db;"
                               required>
                        @error('tanggal_perolehan')
                            <div class="invalid-feedback d-block" style="color: #ef4444;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            <i class="fas fa-count" style="color: #3b82f6; margin-right: 6px;"></i>
                            Jumlah <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="number"
                               name="jumlah"
                               value="{{ old('jumlah', 1) }}"
                               class="form-control @error('jumlah') is-invalid @enderror"
                               style="border-radius: 8px; padding: 8px 12px; border: 1px solid #d1d5db;"
                               min="1"
                               required>
                        @error('jumlah')
                            <div class="invalid-feedback d-block" style="color: #ef4444;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            <i class="fas fa-align-left" style="color: #3b82f6; margin-right: 6px;"></i>
                            Keterangan
                        </label>
                        <textarea name="keterangan"
                                  class="form-control @error('keterangan') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Catatan tambahan (opsional)"
                                  style="border-radius: 8px; border: 1px solid #d1d5db;">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback d-block" style="color: #ef4444;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-submit-blue">
                        <i class="fas fa-save" style="margin-right: 6px;"></i>Simpan Data
                    </button>
                    <a href="{{ route('aset.index') }}"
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