@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Data Barang</h4>
            <small class="text-muted">
                Perbarui informasi barang dalam sistem
            </small>
        </div>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-sm">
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

            <form action="{{ route('barang.update',$barang->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text"
                               name="kode_barang"
                               value="{{ old('kode_barang', $barang->kode_barang) }}"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text"
                               name="nama_barang"
                               value="{{ old('nama_barang', $barang->nama_barang) }}"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id"
                                class="form-select"
                                required>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}"
                                    {{ $barang->kategori_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="mt-3">
                    <button class="btn btn-primary btn-sm">
                        Update Data
                    </button>

                    <a href="{{ route('barang.index') }}"
                       class="btn btn-outline-secondary btn-sm">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
