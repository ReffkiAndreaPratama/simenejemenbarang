@extends('layouts.app')

@section('title', 'Data Ruangan')

@section('content')

<style>
    .header-gradient-cyan {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        color: white;
        padding: 28px 32px;
        border-radius: 12px;
        margin-bottom: 28px;
        box-shadow: 0 8px 24px rgba(6, 182, 212, 0.2);
    }

    .header-gradient-cyan h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .header-gradient-cyan .desc {
        font-size: 14px;
        opacity: 0.95;
    }

    .table-header-cyan {
        background: #ecf8fc;
        border-bottom: 2px solid #a5f3fc;
    }

    .table-header-cyan th {
        color: #0891b2;
        font-weight: 600;
        padding: 14px 12px;
    }

    .table tbody tr {
        border-bottom: 1px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f0f9fc;
        box-shadow: inset 0 0 8px rgba(6, 182, 212, 0.08);
    }

    .btn-add-ruangan {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    }

    .btn-add-ruangan:hover {
        background: linear-gradient(135deg, #0891b2, #0e7490);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(6, 182, 212, 0.4);
        color: white;
    }

    .btn-edit-cyan {
        background-color: #fbbf24;
        border: none;
        color: #78350f;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-edit-cyan:hover {
        background-color: #f59e0b;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(251, 191, 36, 0.3);
    }

    .btn-delete-cyan {
        background-color: #ef4444;
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-delete-cyan:hover {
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
    <div class="header-gradient-cyan">
        <h2>
            <i class="fas fa-door-open"></i>
            Data Ruangan
        </h2>
        <p class="desc">Kelola data ruangan dan lokasi penyimpanan aset kantor</p>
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
            <a href="{{ route('ruangan.create') }}" class="btn btn-add-ruangan">
                <i class="fas fa-plus" style="margin-right: 6px;"></i> Tambah Ruangan
            </a>
        </div>
    </div>

    <div class="card shadow-lg border-0" style="border-radius: 12px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-header-cyan">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Ruangan</th>
                            <th>Keterangan</th>
                            <th width="180" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ruangan as $r)
                        <tr>
                            <td>
                                <span class="badge" style="background: #a5f3fc !important; color: #0891b2;">
                                    {{ $loop->iteration }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-semibold" style="color: #0891b2;">
                                    {{ $r->nama_ruangan }}
                                </span>
                            </td>
                            <td class="text-muted" style="font-size: 13px;">
                                {{ $r->keterangan ?? '-' }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('ruangan.edit', $r->id) }}"
                                   class="btn btn-edit-cyan btn-sm"
                                   style="padding: 6px 12px; font-size: 12px;">
                                    <i class="fas fa-edit" style="margin-right: 4px;"></i>Edit
                                </a>

                                <form action="{{ route('ruangan.destroy', $r->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-delete-cyan btn-sm"
                                            style="padding: 6px 12px; font-size: 12px;"
                                            onclick="return confirm('Yakin hapus ruangan ini?')">
                                        <i class="fas fa-trash-alt" style="margin-right: 4px;"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p class="mt-3">Belum ada data ruangan</p>
                                    <p style="font-size: 12px;">
                                        <a href="{{ route('ruangan.create') }}" class="text-decoration-none" style="color: #06b6d4;">
                                            Klik di sini untuk menambahkan ruangan baru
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
