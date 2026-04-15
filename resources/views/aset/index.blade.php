@extends('layouts.app')

@section('title', 'Data Aset')

@section('content')

<style>
    .header-card {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
    }

    .header-card h2 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
    }

    .table-card {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .table {
        margin-bottom: 0;
    }

    .table th {
        background: #f8fafc;
        color: #1e293b;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        padding: 14px 12px;
    }

    .table td {
        padding: 14px 12px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .btn-sm {
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 6px;
    }

    .btn-group-compact {
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
    }

    .status-aktif { background: linear-gradient(135deg, #10b981, #059669); color: white; }
    .status-rusak { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; }
    .status-dipinjam { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }
    .status-maintenance { background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; }

    .empty-state { text-align: center; padding: 48px 20px; color: #94a3b8; }
    .empty-state i { font-size: 48px; margin-bottom: 12px; opacity: 0.5; }
</style>

<div class="container-fluid">
    <div class="header-card">
        <div>
            <h2><i class="fas fa-cube"></i> Data Aset</h2>
            <p style="margin: 8px 0 0 0; opacity: 0.9;">Kelola dan pantau semua aset barang kantor</p>
        </div>
        <a href="{{ route('aset.create') }}" class="btn btn-light btn-sm" style="font-weight: 600;">
            <i class="fas fa-plus"></i> Tambah Aset
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-3" style="border: none; border-radius: 8px; border-left: 4px solid #10b981; background: #ecfdf5; color: #065f46;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="table-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>📦 Barang</th>
                        <th>🏢 Ruangan</th>
                        <th>📊 Kondisi</th>
                        <th>📅 Tanggal</th>
                        <th>Qty</th>
                        <th>Status</th>
                        <th>QR</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aset as $a)
                    <tr>
                        <td><strong>#{{ $loop->iteration }}</strong></td>
                        <td>
                            <strong class="text-dark">{{ $a->barang->nama_barang }}</strong><br>
                            <small class="text-muted">{{ $a->kode_aset ?? 'N/A' }}</small>
                        </td>
                        <td><small>{{ $a->ruangan->nama_ruangan ?? '-' }}</small></td>
                        <td><small>{{ $a->kondisi->nama_kondisi ?? '-' }}</small></td>
                        <td><small>{{ \Carbon\Carbon::parse($a->tanggal_perolehan)->format('d M Y') }}</small></td>
                        <td><span class="badge" style="background: #e2e8f0; color: #1e293b;">{{ $a->jumlah }}</span></td>
                        <td>
                            @if($a->status == 'aktif')
                                <span class="badge status-aktif"><i class="fas fa-check"></i> Aktif</span>
                            @elseif($a->status == 'rusak')
                                <span class="badge status-rusak"><i class="fas fa-times"></i> Rusak</span>
                            @elseif($a->status == 'dipinjam')
                                <span class="badge status-dipinjam"><i class="fas fa-hand-paper"></i> Dipinjam</span>
                            @else
                                <span class="badge status-maintenance"><i class="fas fa-tools"></i> Maintenance</span>
                            @endif
                        </td>
                        <td>{!! QrCode::size(40)->format('svg')->generate(route('aset.detail', $a->id)) !!}</td>
                        <td>
                            <div class="btn-group-compact">
                                <a href="{{ route('aset.detail', $a->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('aset.edit', $a->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="{{ route('qrcode.download', $a->id) }}" class="btn btn-sm btn-info" target="_blank"><i class="fas fa-print"></i></a>
                                <form action="{{ route('aset.destroy', $a->id) }}" method="POST" class="d-inline" style="margin: 0;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus aset ini?')"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9"><div class="empty-state"><i class="fas fa-inbox"></i><p>Tidak ada data aset</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
