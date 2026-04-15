@extends('layouts.app')

@section('title', 'Dashboard Analytics')

@section('content')

<style>
    .stat-card {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
        border-left: 4px solid #3b82f6;
    }

    .stat-card:hover {
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .stat-card.success { border-left-color: #10b981; }
    .stat-card.danger { border-left-color: #ef4444; }
    .stat-card.warning { border-left-color: #f59e0b; }

    .stat-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 700;
        color: #1e293b;
        line-height: 1;
    }

    .stat-footer {
        font-size: 12px;
        color: #64748b;
        margin-top: 12px;
    }

    .filter-card {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        margin-bottom: 24px;
    }

    .chart-card {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .chart-title {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .alert-custom {
        background: white;
        border-left: 4px solid #ef4444;
        border-radius: 8px;
        padding: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        margin-bottom: 20px;
    }

    .alert-custom.warning {
        border-left-color: #f59e0b;
    }

    .btn-icon {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .progress-container {
        margin-top: 16px;
    }

    .progress-item {
        margin-bottom: 16px;
    }

    .progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 6px;
    }

    .progress {
        height: 8px;
        background: #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-bar {
        border-radius: 4px;
        transition: width 0.3s ease;
    }

    .activity-table {
        font-size: 13px;
    }

    .activity-table th {
        border-top: 1px solid #e2e8f0;
        color: #64748b;
        font-weight: 600;
        padding: 12px;
    }

    .activity-table td {
        border-bottom: 1px solid #e2e8f0;
        padding: 12px;
    }

    .user-avatar {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 12px;
        font-weight: 600;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 12px;
        opacity: 0.5;
    }
</style>

<!-- DATE RANGE FILTER -->
<div class="filter-card">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label for="start_date" class="form-label fw-600 text-sm">Tanggal Mulai</label>
            <input type="date" id="start_date" name="start_date" class="form-control form-control-sm" value="{{ $startDate ?? now()->subDays(30)->format('Y-m-d') }}">
        </div>
        <div class="col-md-3">
            <label for="end_date" class="form-label fw-600 text-sm">Tanggal Akhir</label>
            <input type="date" id="end_date" name="end_date" class="form-control form-control-sm" value="{{ $endDate ?? now()->format('Y-m-d') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100 btn-icon btn-sm">
                <i class="fas fa-filter"></i> Filter
            </button>
        </div>
        <div class="col-md-4 text-end">
            <small class="text-muted d-block">
                📅 {{ isset($startDate) ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'N/A' }} — {{ isset($endDate) ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'N/A' }}
            </small>
        </div>
    </form>
</div>

<!-- ALERTS -->
@if(auth()->user()->role === 'admin' && $maintenanceUrgent > 0)
<div class="alert-custom">
    <div class="d-flex align-items-start gap-3">
        <i class="fas fa-exclamation-triangle text-danger" style="font-size: 20px; margin-top: 2px;"></i>
        <div class="flex-grow-1">
            <strong class="text-danger">⚠️ {{ $maintenanceUrgent }} Aset Memerlukan Maintenance URGENT</strong>
            <p class="mb-0 mt-2 text-muted">Segera periksa dan lakukan maintenance untuk aset-aset berikut.</p>
            <a href="{{ route('maintenance.index') }}" class="btn btn-sm btn-danger mt-3">
                <i class="fas fa-wrench"></i> Lihat Detail
            </a>
        </div>
    </div>
</div>
@elseif(auth()->user()->role === 'admin' && $maintenancePending > 0)
<div class="alert-custom warning">
    <div class="d-flex align-items-start gap-3">
        <i class="fas fa-clock text-warning" style="font-size: 20px; margin-top: 2px;"></i>
        <div class="flex-grow-1">
            <strong class="text-warning">⏰ {{ $maintenancePending }} Aset Pending untuk Maintenance</strong>
            <p class="mb-0 mt-2 text-muted">Aset-aset ini perlu dijadwalkan untuk maintenance dalam waktu dekat.</p>
            <a href="{{ route('maintenance.schedule') }}" class="btn btn-sm btn-warning mt-3">
                <i class="fas fa-calendar"></i> Kelola Jadwal
            </a>
        </div>
    </div>
</div>
@endif

<!-- STATISTIC CARDS -->
<div class="row g-3 mb-4">

    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-label">👜 Total Aset</div>
            <div class="stat-value">{{ number_format($totalAset) }}</div>
            <div class="stat-footer">Keseluruhan aset terdaftar</div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="stat-card success">
            <div class="stat-label">✓ Kondisi Baik</div>
            <div class="stat-value">{{ number_format($kondisiBaik) }}</div>
            <div class="progress-container">
                <div class="progress-item">
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width:{{ $totalAset > 0 ? ($kondisiBaik/$totalAset)*100 : 0 }}%"></div>
                    </div>
                    <small class="text-muted">{{ $totalAset > 0 ? round(($kondisiBaik/$totalAset)*100, 1) : 0 }}%</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="stat-card danger">
            <div class="stat-label">✗ Kondisi Rusak</div>
            <div class="stat-value">{{ number_format($kondisiRusak) }}</div>
            <div class="progress-container">
                <div class="progress-item">
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width:{{ $totalAset > 0 ? ($kondisiRusak/$totalAset)*100 : 0 }}%"></div>
                    </div>
                    <small class="text-muted">{{ $totalAset > 0 ? round(($kondisiRusak/$totalAset)*100, 1) : 0 }}%</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="stat-card warning">
            <div class="stat-label">🔧 Maintenance</div>
            <div class="stat-value">{{ $maintenanceTotal }}</div>
            <div class="stat-footer"><span class="text-danger fw-600">{{ $maintenanceUrgent }} Urgent</span></div>
        </div>
    </div>

</div>

<!-- CHARTS ROW 1 -->
@if(auth()->user()->role === 'admin')
<div class="row g-3 mb-4">

    <div class="col-lg-7">
        <div class="chart-card">
            <div class="chart-title">
                <i class="fas fa-chart-line text-primary"></i>
                Barang Masuk/Keluar (7 Hari Terakhir)
            </div>
            <canvas id="barangChart" height="80"></canvas>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="chart-card">
            <div class="chart-title">
                <i class="fas fa-calendar-alt text-info"></i>
                Ringkasan Bulan Ini
            </div>
            <div class="progress-container">
                <div class="progress-item">
                    <div class="progress-label">
                        <span>📥 Barang Masuk</span>
                        <strong class="text-success">{{ $barangMasukThisMonth }}</strong>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 60%;"></div>
                    </div>
                </div>

                <div class="progress-item">
                    <div class="progress-label">
                        <span>📤 Barang Keluar</span>
                        <strong class="text-danger">{{ $barangKeluarThisMonth }}</strong>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 40%;"></div>
                    </div>
                </div>
            </div>

            <hr style="margin: 20px 0;">

            <div class="d-grid gap-2">
                <a href="{{ route('laporan.barang-masuk.export') }}" class="btn btn-sm btn-success btn-icon">
                    <i class="fas fa-download"></i> Export Masuk
                </a>
                <a href="{{ route('laporan.barang-keluar.export') }}" class="btn btn-sm btn-danger btn-icon">
                    <i class="fas fa-download"></i> Export Keluar
                </a>
            </div>
        </div>
    </div>

</div>
@endif

<!-- CHARTS ROW 2 -->
<div class="row g-3 mb-4">

    <div class="col-lg-6">
        <div class="chart-card">
            <div class="chart-title">
                <i class="fas fa-chart-pie text-warning"></i>
                Aset Berdasarkan Kondisi
            </div>
            <canvas id="kondisiChart" height="100"></canvas>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="chart-card">
            <div class="chart-title">
                <i class="fas fa-chart-doughnut text-info"></i>
                Aset Berdasarkan Ruangan
            </div>
            <canvas id="ruanganChart" height="100"></canvas>
        </div>
    </div>

</div>

<!-- RECENT ACTIVITIES -->
<div class="row g-3">

    <div class="col-lg-8">
        <div class="chart-card">
            <div class="chart-title">
                <i class="fas fa-history text-secondary"></i>
                Aktivitas Terbaru
            </div>
            @if($recentActivities && $recentActivities->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm align-middle activity-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Aktivitas</th>
                            <th>Model</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentActivities as $activity)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($activity->causer->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <span class="fw-600 text-dark">{{ $activity->causer->name ?? 'System' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $activity->description ?? 'Unknown')) }}</span>
                            </td>
                            <td>
                                <small class="text-muted">{{ class_basename($activity->subject_type ?? 'Unknown') }}</small>
                            </td>
                            <td>
                                <small class="text-muted" title="{{ $activity->created_at ?? now() }}">{{ $activity->created_at?->diffForHumans() ?? 'Recently' }}</small>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Belum ada aktivitas</p>
            </div>
            @endif
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
    <div class="col-lg-4">
        <div class="chart-card">
            <div class="chart-title">
                <i class="fas fa-tools text-success"></i>
                Quick Actions - Admin
            </div>
            <div class="d-grid gap-2">
                <a href="{{ route('aset.create') }}" class="btn btn-outline-primary btn-sm btn-icon">
                    <i class="fas fa-plus"></i> Tambah Aset
                </a>
                <a href="{{ route('barang.create') }}" class="btn btn-outline-success btn-sm btn-icon">
                    <i class="fas fa-plus"></i> Tambah Barang
                </a>
                <a href="{{ route('import.create') }}" class="btn btn-outline-info btn-sm btn-icon">
                    <i class="fas fa-upload"></i> Import Data
                </a>
                <a href="{{ route('users.index') }}" class="btn btn-outline-warning btn-sm btn-icon">
                    <i class="fas fa-users"></i> Kelola User
                </a>
                <a href="{{ route('audit-trail.index') }}" class="btn btn-outline-secondary btn-sm btn-icon">
                    <i class="fas fa-history"></i> Audit Trail
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="col-lg-4">
        <div class="chart-card">
            <div class="chart-title">
                <i class="fas fa-tools text-success"></i>
                Quick Actions - Staff
            </div>
            <div class="d-grid gap-2">
                <a href="{{ route('aset.index') }}" class="btn btn-outline-primary btn-sm btn-icon">
                    <i class="fas fa-list"></i> Daftar Aset
                </a>
                <a href="{{ route('aset.create') }}" class="btn btn-outline-success btn-sm btn-icon">
                    <i class="fas fa-plus"></i> Tambah Aset
                </a>
                <a href="{{ route('qrcode.scanner') }}" class="btn btn-outline-info btn-sm btn-icon">
                    <i class="fas fa-qrcode"></i> Scan QR
                </a>
                <a href="{{ route('search.index') }}" class="btn btn-outline-warning btn-sm btn-icon">
                    <i class="fas fa-search"></i> Cari Aset
                </a>
                <a href="{{ route('laporan.aset') }}" class="btn btn-outline-secondary btn-sm btn-icon">
                    <i class="fas fa-file-pdf"></i> Laporan
                </a>
            </div>
        </div>
    </div>
    @endif

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: {
                        family: "'Inter', sans-serif",
                        size: 12,
                        weight: '600'
                    },
                    color: '#64748b',
                    padding: 12,
                    usePointStyle: true
                }
            }
        },
        scales: {
            y: {
                ticks: {
                    color: '#94a3b8',
                    font: {
                        family: "'Inter', sans-serif",
                        size: 11
                    }
                },
                grid: {
                    color: '#e2e8f0',
                    drawBorder: false
                }
            },
            x: {
                ticks: {
                    color: '#94a3b8',
                    font: {
                        family: "'Inter', sans-serif",
                        size: 11
                    }
                },
                grid: {
                    display: false,
                    drawBorder: false
                }
            }
        }
    };

    // Barang Chart
    const barangCtx = document.getElementById('barangChart').getContext('2d');
    new Chart(barangCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($dateLabels ?? []) !!},
            datasets: [
                {
                    label: 'Barang Masuk',
                    data: {!! json_encode($barangMasukData ?? []) !!},
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'Barang Keluar',
                    data: {!! json_encode($barangKeluarData ?? []) !!},
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#ef4444',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }
            ]
        },
        options: chartOptions
    });

    // Kondisi Chart
    const kondisiCtx = document.getElementById('kondisiChart').getContext('2d');
    new Chart(kondisiCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($kondisiLabels ?? []) !!},
            datasets: [{
                data: {!! json_encode($kondisiData ?? []) !!},
                backgroundColor: ['#10b981', '#ef4444', '#f59e0b'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: chartOptions
    });

    // Ruangan Chart
    const ruanganCtx = document.getElementById('ruanganChart').getContext('2d');
    new Chart(ruanganCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($ruanganLabels ?? []) !!},
            datasets: [{
                data: {!! json_encode($ruanganData ?? []) !!},
                backgroundColor: '#3b82f6',
                borderRadius: 6,
                borderSkipped: false
            }]
        },
        options: chartOptions
    });
</script>
@endpush
