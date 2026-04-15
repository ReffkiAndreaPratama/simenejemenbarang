@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')

<style>
    .form-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
    }

    .form-header h1 {
        font-size: 24px;
        margin: 0 0 8px 0;
    }

    .form-header p {
        margin: 0;
        opacity: 0.9;
    }

    .form-card {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .form-card-body {
        padding: 24px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
        display: block;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .alert-error {
        background-color: #fee2e2;
        border: 1px solid #fca5a5;
        color: #991b1b;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 20px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 24px;
        padding-top: 24px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-submit {
        background-color: #3b82f6;
        color: white;
        padding: 10px 24px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-submit:hover {
        background-color: #2563eb;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-cancel {
        background-color: #f1f5f9;
        color: #1e293b;
        padding: 10px 24px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.2s;
    }

    .btn-cancel:hover {
        background-color: #e2e8f0;
    }
</style>

<div class="container-fluid">

    <div class="form-header">
        <h1><i class="fas fa-plus-circle" style="margin-right: 12px;"></i>Tambah Data Barang</h1>
        <p>Tambahkan barang baru ke dalam sistem</p>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>{{ $errors->first() }}
        </div>
    @endif

    <div class="form-card">
        <div class="form-card-body">
            <form action="{{ route('barang.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kode Barang <span style="color: #ef4444;">*</span></label>
                            <input type="text" name="kode_barang" value="{{ old('kode_barang') }}" placeholder="Contoh: BRG-001" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Barang <span style="color: #ef4444;">*</span></label>
                            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" placeholder="Masukkan nama barang" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kategori <span style="color: #ef4444;">*</span></label>
                            <select name="kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit"><i class="fas fa-save" style="margin-right: 8px;"></i>Simpan</button>
                    <a href="{{ route('barang.index') }}" class="btn-cancel"><i class="fas fa-times" style="margin-right: 8px;"></i>Batal</a>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
