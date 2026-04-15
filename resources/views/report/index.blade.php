@extends('layouts.app')

@section('title', 'Generate Reports')

@section('content')

<style>
    .header-card {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
    }

    .header-card h2 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
    }

    .header-card p {
        margin: 8px 0 0 0;
        opacity: 0.9;
        font-size: 14px;
    }

    .report-card {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .report-card:hover {
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        transform: translateY(-4px);
    }

    .report-icon {
        width: 56px;
        height: 56px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 24px;
    }

    .report-icon.primary {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
    }

    .report-icon.success {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .report-icon.warning {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .report-icon.danger {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }

    .report-card h5 {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin: 12px 0;
    }

    .report-card p {
        font-size: 13px;
        color: #64748b;
        margin: 0 0 16px 0;
        flex-grow: 1;
    }

    .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
    }

    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .btn {
        font-weight: 600;
        padding: 10px 16px;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .report-form {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
</style>

<div class="container-fluid">
    <!-- HEADER -->
    <div class="header-card">
        <h2><i class="fas fa-file-pdf"></i> Generate Reports</h2>
        <p>Buat laporan komprehensif dalam format PDF untuk keperluan management dan arsip</p>
    </div>

    <!-- REPORT CARDS -->
    <div class="row g-3 mb-4">
        <!-- Asset by Location Report -->
        <div class="col-md-6 col-lg-6">
            <div class="report-card">
                <div class="report-icon primary">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h5>📍 Aset per Ruangan</h5>
                <p>Laporan terperinci dari semua aset yang tersedia di setiap ruangan dengan kategori dan kondisi</p>
                
                <form action="{{ route('report.aset-by-location') }}" method="POST" class="report-form">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-600 text-uppercase" style="letter-spacing: 0.5px;">Pilih Ruangan</label>
                        <select name="ruangan_id" class="form-select form-select-sm" required>
                            <option value="">-- Semua Ruangan --</option>
                            @foreach($ruangans as $ruangan)
                                <option value="{{ $ruangan->id }}">{{ $ruangan->nama_ruangan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-sm">
                        <i class="fas fa-download"></i> Download PDF
                    </button>
                </form>
            </div>
        </div>

        <!-- Condition Distribution Report -->
        <div class="col-md-6 col-lg-6">
            <div class="report-card">
                <div class="report-icon success">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <h5>📊 Distribusi Kondisi</h5>
                <p>Analisis visual dan statistik tentang kondisi aset: Baik, Rusak, dan Perlu Perbaikan</p>
                
                <form action="#" class="report-form" style="opacity: 0.5;">
                    @csrf
                    <button type="submit" class="btn btn-success w-100 btn-sm" disabled>
                        <i class="fas fa-download"></i> Coming Soon
                    </button>
                </form>
            </div>
        </div>

        <!-- Maintenance Schedule Report -->
        <div class="col-md-6 col-lg-6">
            <div class="report-card">
                <div class="report-icon warning">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h5>🔧 Jadwal Maintenance</h5>
                <p>Daftar lengkap aset yang memerlukan pemeliharaan dengan tingkat prioritas dan estimasi waktu</p>
                
                <form action="#" class="report-form" style="opacity: 0.5;">
                    @csrf
                    <button type="submit" class="btn btn-warning w-100 btn-sm" disabled>
                        <i class="fas fa-download"></i> Coming Soon
                    </button>
                </form>
            </div>
        </div>

        <!-- Inventory Valuation Report -->
        <div class="col-md-6 col-lg-6">
            <div class="report-card">
                <div class="report-icon danger">
                    <i class="fas fa-boxes"></i>
                </div>
                <h5>💰 Valuasi Inventory</h5>
                <p>Laporan inventaris barang dengan detail jumlah, kategori, dan estimasi nilai aset</p>
                
                <form action="#" class="report-form" style="opacity: 0.5;">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100 btn-sm" disabled>
                        <i class="fas fa-download"></i> Coming Soon
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
