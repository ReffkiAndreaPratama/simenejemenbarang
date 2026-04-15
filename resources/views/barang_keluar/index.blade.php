@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Barang Keluar</h4>
            <small class="text-muted">
                Riwayat transaksi pengeluaran barang
            </small>
        </div>

        <a href="{{ route('barang-keluar.create') }}"
           class="btn btn-primary btn-sm">
            + Tambah Transaksi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Barang</th>
                            <th>Tanggal Keluar</th>
                            <th>Jumlah</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">
                                {{ $d->barang->nama_barang }}
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($d->tanggal_keluar)->format('d M Y') }}
                            </td>
                            <td>
                                <span class="badge bg-danger">
                                    - {{ $d->jumlah }}
                                </span>
                            </td>
                            <td class="text-center">

                                <a href="{{ route('barang-keluar.edit', $d->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('barang-keluar.destroy', $d->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Hapus data?')">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada data barang keluar
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection
