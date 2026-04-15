@extends('layouts.app')

@section('title', 'Ambil Laporan - Semua Jenis')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <div class="d-flex align-items-center gap-3">
                <i class="fas fa-chart-bar" style="font-size: 32px; color: #3b82f6;"></i>
                <div>
                    <h2 class="mb-1">📊 Ambil Laporan</h2>
                    <p class="text-muted mb-0">Pilih jenis laporan yang ingin diambil/export</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- LAPORAN ASET -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-lift">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-laptop text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-1">Laporan Aset Lengkap</h5>
                            <small class="text-muted">Data aset, kondisi, ruangan & status</small>
                        </div>
                    </div>
                    <div class="flex-grow-1 d-flex align-items-center">
                        <a href="{{ route('laporan.aset') }}" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-eye"></i> Lihat Laporan
                        </a>
                    </div>
                    <div class="mt-3 pt-3 border-top">
                        <div class="d-grid gap-2">
                            <a href="{{ route('laporan.aset.cetak') }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-print"></i> Cetak PDF
                            </a>
                            <a href="{{ route('laporan.aset.export') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- LAPORAN BARANG MASUK -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-lift">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-arrow-down text-success fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-1">Laporan Barang Masuk</h5>
                            <small class="text-muted">Riwayat penerimaan barang</small>
                        </div>
                    </div>
                    <div class="flex-grow-1 d-flex align-items-center">
                        <a href="{{ route('barang-masuk.index') }}" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-list"></i> Lihat Data
                        </a>
                    </div>
                    <div class="mt-3 pt-3 border-top">
                        <div class="d-grid gap-2">
                            <a href="{{ route('laporan.barang-masuk.export') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- LAPORAN BARANG KELUAR -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-lift">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-arrow-up text-danger fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-1">Laporan Barang Keluar</h5>
                            <small class="text-muted">Riwayat pengeluaran barang</small>
                        </div>
                    </div>
                    <div class="flex-grow-1 d-flex align-items-center">
                        <a href="{{ route('barang-keluar.index') }}" class="btn btn-danger btn-lg w-100">
                            <i class="fas fa-list"></i> Lihat Data
                        </a>
                    </div>
                    <div class="mt-3 pt-3 border-top">
                        <div class="d-grid gap-2">
                            <a href="{{ route('laporan.barang-keluar.export') }}" class="btn btn-danger btn-sm">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- LAPORAN MAINTENANCE (Admin Only) -->
        @if(auth()->user()->role === 'admin')
        <div class="col-lg-6 col-md-12">
            <div class="card h-100 shadow-sm border-0 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-tools text-warning fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-1">Laporan Maintenance</h5>
                            <small class="text-muted">Riwayat maintenance & jadwal</small>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('maintenance.index') }}" class="btn btn-warning">
                            <i class="fas fa-list"></i> Lihat Maintenance
                        </a>
                        <a href="{{ route('maintenance.schedule') }}" class="btn btn-outline-warning">
                            <i class="fas fa-calendar"></i> Jadwal Maintenance
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- AUDIT TRAIL (Admin Only) -->
        @if(auth()->user()->role === 'admin')
        <div class="col-lg-6 col-md-12">
            <div class="card h-100 shadow-sm border-0 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-secondary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-history text-secondary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-1">Audit Trail</h5>
                            <small class="text-muted">Log aktivitas sistem lengkap</small>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('audit-trail.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list"></i> Lihat Audit Trail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
.hover-lift {
    transition: all 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1) !important;
}

.card {
    border-radius: 12px;
}

.card-title {
    color: #1e293b;
    font-weight: 600;
}

.btn-lg {
    font-size: 1rem;
    padding: 12px 20px;
}
</style>

@endsection

