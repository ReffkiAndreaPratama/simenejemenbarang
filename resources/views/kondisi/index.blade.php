@extends('layouts.app')

@section('title', 'Data Kondisi')

@section('content')

<style>
    .header-gradient-green {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 28px 32px;
        border-radius: 12px;
        margin-bottom: 28px;
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.2);
    }

    .header-gradient-green h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .header-gradient-green .desc {
        font-size: 14px;
        opacity: 0.95;
    }

    .table-header-green {
        background: #ecfdf5;
        border-bottom: 2px solid #a7f3d0;
    }

    .table-header-green th {
        color: #059669;
        font-weight: 600;
        padding: 14px 12px;
    }

    .table tbody tr {
        border-bottom: 1px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f0fdf4;
        box-shadow: inset 0 0 8px rgba(16, 185, 129, 0.08);
    }

    .btn-add-kondisi {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-add-kondisi:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        color: white;
    }

    .btn-edit-green {
        background-color: #fbbf24;
        border: none;
        color: #78350f;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-edit-green:hover {
        background-color: #f59e0b;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(251, 191, 36, 0.3);
    }

    .btn-delete-green {
        background-color: #ef4444;
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-delete-green:hover {
        background-color: #dc2626;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #9ca3af;
    }

    .empty-state i {
        font-size: 48px;
        color: #d1d5db;
        margin-bottom: 12px;
    }
</style>

<div class="container-fluid">
    <!-- HEADER -->
    <div class="header-gradient-green">
        <h2>
            <i class="fas fa-check-circle"></i>
            Data Kondisi Barang
        </h2>
        <p class="desc">Kelola klasifikasi kondisi aset (Baik, Rusak, Maintenance, dll)</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('kondisi.create') }}" class="btn btn-add-kondisi">
                <i class="fas fa-plus" style="margin-right: 6px;"></i> Tambah Kondisi
            </a>
        </div>
    </div>

    <div class="card shadow-lg border-0" style="border-radius: 12px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-header-green">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Kondisi</th>
                            <th width="180" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kondisi as $k)
                        <tr>
                            <td>
                                <span class="badge" style="background: #a7f3d0 !important; color: #059669;">
                                    {{ $loop->iteration }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-semibold" style="color: #059669;">
                                    {{ $k->nama_kondisi }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('kondisi.edit', $k->id) }}"
                                   class="btn btn-edit-green btn-sm"
                                   style="padding: 6px 12px; font-size: 12px;">
                                    <i class="fas fa-edit" style="margin-right: 4px;"></i>Edit
                                </a>

                                <form action="{{ route('kondisi.destroy', $k->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-delete-green btn-sm"
                                            style="padding: 6px 12px; font-size: 12px;"
                                            onclick="return confirm('Yakin hapus kondisi ini?')">
                                        <i class="fas fa-trash-alt" style="margin-right: 4px;"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p class="mt-3">Belum ada data kondisi</p>
                                    <p style="font-size: 12px;">
                                        <a href="{{ route('kondisi.create') }}" class="text-decoration-none" style="color: #10b981;">
                                            Klik di sini untuk menambahkan kondisi baru
                                        </a>
                                    </p>
                                </div>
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
