@extends('layouts.app')

@section('title', 'Audit Trail')

@section('content')

<style>
    .header-card {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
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

    .filter-card {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        margin-bottom: 24px;
    }

    .table-card {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .table-responsive {
        border-radius: 8px;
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
        vertical-align: middle;
        border-bottom: 1px solid #e2e8f0;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f8fafc;
    }

    .badge {
        font-weight: 600;
        padding: 6px 12px;
        font-size: 11px;
        letter-spacing: 0.5px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 8px;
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

    .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .action-buttons {
        display: flex;
        gap: 6px;
    }

    .empty-state {
        text-align: center;
        padding: 48px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 12px;
        opacity: 0.5;
    }

    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .form-select, .form-control {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
    }

    .form-select:focus, .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
</style>

<div class="container-fluid">
    <!-- HEADER -->
    <div class="header-card">
        <h2><i class="fas fa-history"></i> Audit Trail</h2>
        <p>Riwayat lengkap semua perubahan di sistem untuk keperluan audit dan compliance</p>
    </div>

    <!-- FILTER SECTION -->
    <div class="filter-card">
        <form method="GET" class="row g-2">
            <div class="col-md-2">
                <label class="form-label">👤 User</label>
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">-- Semua User --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected(($filters['user_id'] ?? null) == $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">📌 Model</label>
                <select name="model" class="form-select form-select-sm">
                    <option value="">-- Semua Model --</option>
                    @foreach($models as $model)
                        <option value="{{ $model }}" @selected(($filters['model'] ?? null) == $model)>
                            {{ $model }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">⚡ Action</label>
                <select name="action" class="form-select form-select-sm">
                    <option value="">-- Semua Action --</option>
                    @foreach($actions as $action)
                        <option value="{{ $action }}" @selected(($filters['action'] ?? null) == $action)>
                            {{ ucfirst($action) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">📅 Dari</label>
                <input type="date" name="date_from" class="form-control form-control-sm" 
                    value="{{ $filters['date_from'] ?? '' }}">
            </div>

            <div class="col-md-2">
                <label class="form-label">📅 Hingga</label>
                <input type="date" name="date_to" class="form-control form-control-sm"
                    value="{{ $filters['date_to'] ?? '' }}">
            </div>

            <div class="col-md-2">
                <div class="d-grid gap-2 pt-4">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('audit-trail.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- LOGS TABLE -->
    <div class="table-card">
        @if($logs && $logs->count() > 0)
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th width="15%">⏱️ Waktu</th>
                        <th width="14%">👤 User</th>
                        <th width="12%">⚡ Action</th>
                        <th width="12%">📌 Model</th>
                        <th width="10%">🔑 ID</th>
                        <th width="22%">📝 Deskripsi</th>
                        <th width="15%">🔍 Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <td>
                                <small class="text-muted">{{ $log->created_at->format('d M Y') }}</small><br>
                                <small class="fw-600">{{ $log->created_at->format('H:i:s') }}</small>
                            </td>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <small class="fw-600 text-dark">{{ $log->user->name ?? 'System' }}</small>
                                        <br>
                                        <small class="text-muted">{{ substr($log->user->email ?? '-', 0, 20) }}..</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $colors = [
                                        'created' => 'success',
                                        'updated' => 'info',
                                        'deleted' => 'danger',
                                        'batch_updated' => 'warning'
                                    ];
                                    $color = $colors[$log->action] ?? 'secondary';
                                    $icons = [
                                        'created' => 'fa-plus-circle',
                                        'updated' => 'fa-edit',
                                        'deleted' => 'fa-trash',
                                        'batch_updated' => 'fa-layer-group'
                                    ];
                                    $icon = $icons[$log->action] ?? 'fa-circle';
                                @endphp
                                <span class="badge bg-{{ $color }}">
                                    <i class="fas {{ $icon }}"></i> {{ ucfirst($log->action) }}
                                </span>
                            </td>
                            <td>
                                <small class="fw-600">{{ $log->model }}</small>
                            </td>
                            <td>
                                <code class="text-primary">#{{ $log->model_id }}</code>
                            </td>
                            <td>
                                <small class="text-muted">{{ $log->description ?? 'Perubahan pada ' . $log->model }}</small>
                            </td>
                            <td>
                                <a href="{{ route('audit-trail.show', $log->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $logs->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p class="mt-3">Tidak ada data audit trail untuk ditampilkan</p>
            <small class="text-muted">Mulai buat perubahan di sistem untuk melihat riwayat aktivitas</small>
        </div>
        @endif
    </div>
</div>

@endsection
