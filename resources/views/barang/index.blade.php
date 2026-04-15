@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')

<style>
    .header-card {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
    }

    .header-card h1 {
        font-size: 28px;
        margin: 0 0 8px 0;
    }

    .header-card p {
        margin: 0;
        opacity: 0.9;
    }

    .table-card {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .table-card table {
        margin-bottom: 0;
    }

    .table-card thead {
        background-color: #f8fafc;
    }

    .table-card thead th {
        border-bottom: 2px solid #e2e8f0;
        font-weight: 600;
        color: #1e293b;
        padding: 14px 12px;
    }

    .table-card tbody tr {
        border-bottom: 1px solid #e2e8f0;
        transition: background-color 0.2s;
    }

    .table-card tbody tr:hover {
        background-color: #f8fafc;
    }

    .table-card tbody td {
        padding: 12px;
        vertical-align: middle;
    }

    .badge-code {
        background-color: #ede9fe;
        color: #6d28d9;
        font-weight: 500;
        padding: 4px 10px;
        border-radius: 6px;
    }

    .badge-category {
        background-color: #dbeafe;
        color: #1e40af;
        font-weight: 500;
        padding: 4px 10px;
        border-radius: 6px;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }

    .action-btn.edit {
        background-color: #fef3c7;
        color: #92400e;
    }

    .action-btn.edit:hover {
        background-color: #fcd34d;
        color: #78350f;
    }

    .action-btn.delete {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .action-btn.delete:hover {
        background-color: #fca5a5;
        color: #7f1d1d;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #64748b;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 16px;
        opacity: 0.3;
    }

    .empty-state p {
        font-size: 16px;
        margin: 0;
    }

    .alert-success {
        background-color: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 20px;
    }
</style>

<div class="container-fluid">

    <!-- HEADER CARD -->
    <div class="header-card">
        <h1><i class="fas fa-box" style="margin-right: 12px;"></i>Data Barang</h1>
        <p>Kelola daftar seluruh barang yang terdaftar dalam sistem</p>
    </div>

    @if(session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle" style="margin-right: 8px;"></i>{{ session('success') }}
        </div>
    @endif

    <div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
        <a href="{{ route('barang.create') }}" class="btn btn-primary" style="padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer; font-weight: 500;">
            <i class="fas fa-plus" style="margin-right: 8px;"></i>Tambah Data
        </a>
    </div>

    <!-- TABLE CARD -->
    <div class="table-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
<th>Kategori</th>
                        <th>Stock Saat ini</th>
                        <th>Min/Max</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $b)
                        <tr>
                            <td><strong>{{ $loop->iteration }}</strong></td>
                            <td><span class="badge-code">{{ $b->kode_barang }}</span></td>
                            <td>{{ $b->nama_barang }}</td>
<td><span class="badge-category">{{ $b->kategori->nama_kategori ?? '-' }}</span></td>
                            <td>
                                <span class="badge bg-primary fs-6">{{ $b->max_stock }}</span>
                            </td>
                            <td>
                                <small class="text-muted">Min: {{ $b->min_stock }}</small><br>
                                <small>Max: {{ $b->max_stock }}</small>
                            </td>
                            <td>
                                <a href="{{ route('barang.edit',$b->id) }}" class="action-btn edit">
                                    <i class="fas fa-edit"></i>Edit
                                </a>
                                <form action="{{ route('barang.destroy',$b->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn delete" onclick="return confirm('Hapus data ini?')">
                                        <i class="fas fa-trash"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Data barang belum tersedia</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
