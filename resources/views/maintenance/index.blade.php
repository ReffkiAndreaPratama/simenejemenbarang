@extends('layouts.app')

@section('title', 'Maintenance Management')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-2">Manajemen Maintenance Aset</h3>
            <p class="text-muted">Kelola jadwal dan status maintenance aset kantor</p>
        </div>
    </div>

    <!-- ALERT CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small>MAINTENANCE URGENT</small>
                            <h3 class="fw-bold">{{ $asetUrgent->count() }}</h3>
                            <small>Butuh segera</small>
                        </div>
                        <i class="bi bi-exclamation-triangle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small>MAINTENANCE PENDING</small>
                            <h3 class="fw-bold">{{ $asetPending->count() }}</h3>
                            <small>Dalam 30 hari</small>
                        </div>
                        <i class="bi bi-clock fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small>ASET NORMAL</small>
                            <h3 class="fw-bold">{{ $asetNormal->count() }}</h3>
                            <small>Kondisi baik</small>
                        </div>
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- URGENT MAINTENANCE -->
    @if($asetUrgent->count() > 0)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-danger text-white">
            <h6 class="fw-bold mb-0">⚠️ Maintenance URGENT ({{ $asetUrgent->count() }})</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Aset</th>
                            <th>Barang</th>
                            <th>Ruangan</th>
                            <th>Jadwal</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($asetUrgent as $aset)
                        <tr>
                            <td>
                                <a href="{{ route('aset.detail', $aset->id) }}" class="fw-bold text-danger">
                                    {{ $aset->kode_aset }}
                                </a>
                            </td>
                            <td>{{ $aset->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $aset->ruangan->nama_ruangan ?? '-' }}</td>
                            <td>
                                {{ optional($aset->next_maintenance)->format('d/m/Y H:i') }}
                                @if($aset->next_maintenance && $aset->next_maintenance->isPast())
                                    <span class="badge bg-danger">TERLAMBAT</span>
                                @endif
                            </td>
                            <td><small>{{ Str::limit($aset->maintenance_notes, 50) }}</small></td>
                            <td>
                                <button class="btn btn-sm btn-success" onclick="completeMaintenance({{ $aset->id }})">
                                    <i class="bi bi-check"></i> Selesai
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- PENDING MAINTENANCE -->
    @if($asetPending->count() > 0)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-warning text-dark">
            <h6 class="fw-bold mb-0">⏰ Maintenance PENDING ({{ $asetPending->count() }})</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Aset</th>
                            <th>Barang</th>
                            <th>Ruangan</th>
                            <th>Jadwal</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($asetPending as $aset)
                        <tr>
                            <td>
                                <a href="{{ route('aset.detail', $aset->id) }}" class="fw-bold">
                                    {{ $aset->kode_aset }}
                                </a>
                            </td>
                            <td>{{ $aset->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $aset->ruangan->nama_ruangan ?? '-' }}</td>
                            <td>{{ optional($aset->next_maintenance)->format('d/m/Y H:i') }}</td>
                            <td><small>{{ Str::limit($aset->maintenance_notes, 50) }}</small></td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="completeMaintenance({{ $aset->id }})">
                                    <i class="bi bi-check"></i> Selesai
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- RECENT MAINTENANCE -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-light">
            <h6 class="fw-bold mb-0">📋 Aset dengan Maintenance Normal</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Aset</th>
                            <th>Barang</th>
                            <th>Ruangan</th>
                            <th>Last Maintenance</th>
                            <th>Next Scheduled</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($asetNormal as $aset)
                        <tr>
                            <td>
                                <a href="{{ route('aset.detail', $aset->id) }}" class="fw-bold">
                                    {{ $aset->kode_aset }}
                                </a>
                            </td>
                            <td>{{ $aset->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $aset->ruangan->nama_ruangan ?? '-' }}</td>
                            <td>{{ optional($aset->last_maintenance)->format('d/m/Y') ?? 'Belum' }}</td>
                            <td>{{ optional($aset->next_maintenance)->format('d/m/Y') ?? '-' }}</td>
                            <td>
                                <span class="badge bg-success">Normal</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
function completeMaintenance(asetId) {
    if (confirm('Tandai maintenance ini sebagai selesai?')) {
        Swal.fire({
            title: 'Catatan Maintenance',
            input: 'textarea',
            inputPlaceholder: 'Masukkan catatan maintenance (opsional)',
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            confirmButtonColor: '#28a745'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/maintenance/${asetId}/complete`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        notes: result.value || ''
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Berhasil', 'Maintenance berhasil dicatat', 'success')
                            .then(() => location.reload());
                    }
                })
                .catch(err => {
                    Swal.fire('Error', 'Terjadi kesalahan', 'error');
                    console.error(err);
                });
            }
        });
    }
}
</script>
@endsection
