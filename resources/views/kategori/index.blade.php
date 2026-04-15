@extends('layouts.app')

@section('title', 'Data Kategori')

@section('content')

<style>
    .header-gradient-purple {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: white;
        padding: 28px 32px;
        border-radius: 12px;
        margin-bottom: 28px;
        box-shadow: 0 8px 24px rgba(139, 92, 246, 0.2);
    }

    .header-gradient-purple h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .header-gradient-purple .desc {
        font-size: 14px;
        opacity: 0.95;
    }

    .table-header-purple {
        background: #f8f4ff;
        border-bottom: 2px solid #c4b5fd;
    }

    .table-header-purple th {
        color: #7c3aed;
        font-weight: 600;
        padding: 14px 12px;
    }

    .table tbody tr {
        border-bottom: 1px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #faf5ff;
        box-shadow: inset 0 0 8px rgba(139, 92, 246, 0.08);
    }

    .btn-add-kategori {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
    }

    .btn-add-kategori:hover {
        background: linear-gradient(135deg, #7c3aed, #6d28d9);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(139, 92, 246, 0.4);
        color: white;
    }

    .btn-edit-purple {
        background-color: #fbbf24;
        border: none;
        color: #78350f;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-edit-purple:hover {
        background-color: #f59e0b;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(251, 191, 36, 0.3);
    }

    .btn-delete-purple {
        background-color: #ef4444;
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-delete-purple:hover {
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
    <div class="header-gradient-purple">
        <h2>
            <i class="fas fa-tags"></i>
            Data Kategori Barang
        </h2>
        <p class="desc">Kelola kategori untuk pengelompokan aset dan barang kantor</p>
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
            <a href="{{ route('kategori.create') }}" class="btn btn-add-kategori">
                <i class="fas fa-plus" style="margin-right: 6px;"></i> Tambah Kategori
            </a>
        </div>
    </div>

    <div class="card shadow-lg border-0" style="border-radius: 12px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-header-purple">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Kategori</th>
                            <th>Keterangan</th>
                            <th width="180" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategori as $k)
                        <tr>
                            <td>
                                <span class="badge bg-purple" style="background: #c4b5fd !important; color: #7c3aed;">
                                    {{ $loop->iteration }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-semibold" style="color: #7c3aed;">
                                    {{ $k->nama_kategori }}
                                </span>
                            </td>
                            <td class="text-muted" style="font-size: 13px;">
                                {{ $k->keterangan ?? '-' }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('kategori.edit', $k->id) }}"
                                   class="btn btn-edit-purple btn-sm"
                                   style="padding: 6px 12px; font-size: 12px;">
                                    <i class="fas fa-edit" style="margin-right: 4px;"></i>Edit
                                </a>

                                <form action="{{ route('kategori.destroy', $k->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-delete-purple btn-sm"
                                            style="padding: 6px 12px; font-size: 12px;"
                                            onclick="return confirm('Yakin hapus kategori ini?')">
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
                                    <p class="mt-3">Belum ada kategori yang ditambahkan</p>
                                    <p style="font-size: 12px;">
                                        <a href="{{ route('kategori.create') }}" class="text-decoration-none" style="color: #8b5cf6;">
                                            Klik di sini untuk menambahkan kategori baru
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
