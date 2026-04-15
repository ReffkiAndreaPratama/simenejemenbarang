@extends('layouts.app')

@section('title', 'Edit Barang Keluar')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Data Barang Keluar</h4>
            <small class="text-muted">
                Perbarui transaksi pengeluaran barang
            </small>
        </div>
        <a href="{{ route('barang-keluar.index') }}" class="btn btn-secondary btn-sm">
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

            <form action="{{ route('barang-keluar.update', $barangKeluar->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Barang</label>
                        <select name="barang_id"
                                class="form-select"
                                required>
                            @foreach($barang as $b)
                                <option value="{{ $b->id }}"
                                    {{ old('barang_id', $barangKeluar->barang_id) == $b->id ? 'selected' : '' }}>
                                    {{ $b->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Keluar</label>
                        <input type="date"
                               name="tanggal_keluar"
                               value="{{ old('tanggal_keluar', $barangKeluar->tanggal_keluar) }}"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number"
                               name="jumlah"
                               value="{{ old('jumlah', $barangKeluar->jumlah) }}"
                               class="form-control"
                               min="1"
                               required>
                    </div>

                </div>

                <div class="mt-3">
                    <button class="btn btn-primary btn-sm">
                        Update Transaksi
                    </button>

                    <a href="{{ route('barang-keluar.index') }}"
                       class="btn btn-outline-secondary btn-sm">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
