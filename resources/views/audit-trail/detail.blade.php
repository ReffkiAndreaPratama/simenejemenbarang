@extends('layouts.app')

@section('title', 'Detail Activity Log')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('audit-trail.index') }}" class="btn btn-secondary btn-sm">
                ← Kembali
            </a>
        </div>
    </div>

    @if($activity)
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Detail Aktivitas</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Pengguna</label>
                            <p>{{ $activity->user->name ?? 'System' }} <br><small class="text-muted">({{ $activity->user->email ?? '-' }})</small></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Aksi</label>
                            <p>
                                <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $activity->action)) }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Model</label>
                            <p>{{ $activity->model }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Model ID</label>
                            <p>{{ $activity->model_id }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Waktu</label>
                            <p>{{ \Carbon\Carbon::parse($activity->created_at)->format('d/m/Y H:i:s') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Alamat IP</label>
                            <p><code>{{ $activity->ip_address ?? '-' }}</code></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">User Agent</label>
                            <p style="font-size: 11px; word-break: break-all;">{{ $activity->user_agent ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($activity->changes && count($activity->changes) > 0)
            <div class="card mt-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Perubahan Data</h5>
                </div>
                <div class="card-body">
                    @php
                        $changes = is_array($activity->changes) ? $activity->changes : json_decode($activity->changes, true);
                    @endphp

                    @if(is_array($changes) && count($changes) > 0)
                        @foreach($changes as $field => $values)
                        <div class="row mb-3 pb-3 border-bottom">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ ucfirst(str_replace('_', ' ', $field)) }}</label>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-danger alert-sm py-2 mb-0">
                                    <strong>Sebelumnya:</strong>
                                    <br>
                                    @if(is_array($values) && isset($values['old']))
                                        <code>{{ is_array($values['old']) ? json_encode($values['old']) : $values['old'] }}</code>
                                    @else
                                        <code>{{ is_array($values) ? json_encode($values) : $values }}</code>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-success alert-sm py-2 mb-0">
                                    <strong>Sesudahnya:</strong>
                                    <br>
                                    @if(is_array($values) && isset($values['new']))
                                        <code>{{ is_array($values['new']) ? json_encode($values['new']) : $values['new'] }}</code>
                                    @else
                                        <code>{{ is_array($values) ? json_encode($values) : $values }}</code>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted">Tidak ada perubahan data yang tercatat</p>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Informasi Tambahan</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Status Aktivitas</label>
                        <p>
                            @if($activity->action === 'deleted')
                                <span class="badge bg-danger">Dihapus</span>
                            @elseif($activity->action === 'created')
                                <span class="badge bg-success">Dibuat</span>
                            @elseif($activity->action === 'updated')
                                <span class="badge bg-warning">Diperbarui</span>
                            @else
                                <span class="badge bg-info">{{ ucfirst($activity->action) }}</span>
                            @endif
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tipe Aksi</label>
                        <p>
                            @if(str_contains($activity->action, 'batch'))
                                <span class="badge bg-primary">Batch Operation</span>
                            @elseif(str_contains($activity->action, 'disposal'))
                                <span class="badge bg-dark">Disposal</span>
                            @else
                                <span class="badge bg-secondary">Standard</span>
                            @endif
                        </p>
                    </div>

                    <hr>

                    <button class="btn btn-sm btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#rawDataModal">
                        Lihat Data Raw
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Raw Data Modal -->
    <div class="modal fade" id="rawDataModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Data Raw JSON</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <pre style="background: #f5f5f5; padding: 15px; border-radius: 4px; max-height: 400px; overflow-y: auto;">{{ json_encode($activity->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @else
    <div class="alert alert-warning">
        Activity log tidak ditemukan
    </div>
    @endif
</div>
@endsection
