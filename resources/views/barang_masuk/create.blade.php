@extends('layouts.app')

@section('title', 'Tambah Barang Masuk')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Data Barang Masuk</h4>
            <small class="text-muted">
                Catat transaksi penambahan stok barang
            </small>
        </div>
        <a href="{{ route('barang-masuk.index') }}" class="btn btn-secondary btn-sm">
            ← Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('barang-masuk.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Barang</label>
                        <select name="barang_id"
                                class="form-select"
                                required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $b)
                                <option value="{{ $b->id }}"
                                    {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date"
                               name="tanggal_masuk"
                               value="{{ old('tanggal_masuk') }}"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number"
                               name="jumlah"
                               value="{{ old('jumlah') }}"
                               class="form-control"
                               min="1"
                               required>
                    </div>

                </div>

                <div class="mt-3">
                    <button class="btn btn-primary btn-sm">
                        Simpan Transaksi
                    </button>

                    <a href="{{ route('barang-masuk.index') }}"
                       class="btn btn-outline-secondary btn-sm">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
