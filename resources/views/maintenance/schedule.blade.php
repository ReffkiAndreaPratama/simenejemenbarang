@extends('layouts.app')

@section('title', 'Jadwal Maintenance')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-2">Atur Jadwal Maintenance</h3>
            <p class="text-muted">Tetapkan jadwal pemeliharaan untuk aset</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="maintenanceTable">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Aset</th>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th>Ruangan</th>
                            <th>Last Maintenance</th>
                            <th>Next Scheduled</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($aset as $item)
                        <tr>
                            <td class="fw-bold">
                                <a href="{{ route('aset.detail', $item->id) }}">
                                    {{ $item->kode_aset }}
                                </a>
                            </td>
                            <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $item->barang->kategori->nama_kategori ?? '-' }}</td>
                            <td>{{ $item->ruangan->nama_ruangan ?? '-' }}</td>
                            <td>
                                {{ optional($item->last_maintenance)->format('d/m/Y H:i') ?? 'Belum' }}
                            </td>
                            <td>
                                {{ optional($item->next_maintenance)->format('d/m/Y H:i') ?? 'Belum dijadwalkan' }}
                            </td>
                            <td>
                                @if($item->maintenance_status == 'urgent')
                                    <span class="badge bg-danger">URGENT</span>
                                @elseif($item->maintenance_status == 'pending')
                                    <span class="badge bg-warning">PENDING</span>
                                @else
                                    <span class="badge bg-success">NORMAL</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="editSchedule({{ $item->id }})">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Modal Edit Schedule -->
<div class="modal fade" id="scheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Atur Jadwal Maintenance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="scheduleForm">
                <div class="modal-body">
                    <input type="hidden" id="asetId">
                    
                    <div class="mb-3">
                        <label class="form-label">Jadwal Maintenance</label>
                        <input type="datetime-local" class="form-control" id="nextMaintenance" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea class="form-control" id="maintenanceNotes" rows="3" placeholder="Catatan maintenance (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const scheduleModal = new bootstrap.Modal(document.getElementById('scheduleModal'));

function editSchedule(asetId) {
    document.getElementById('asetId').value = asetId;
    document.getElementById('nextMaintenance').value = '';
    document.getElementById('maintenanceNotes').value = '';
    scheduleModal.show();
}

document.getElementById('scheduleForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const asetId = document.getElementById('asetId').value;
    const nextMaintenance = document.getElementById('nextMaintenance').value;
    const notes = document.getElementById('maintenanceNotes').value;

    fetch(`/maintenance/${asetId}/schedule`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            next_maintenance: nextMaintenance,
            maintenance_notes: notes
        })
    })
    .then(response => response.text())
    .then(data => {
        Swal.fire('Berhasil', 'Jadwal maintenance telah diperbarui', 'success')
            .then(() => {
                scheduleModal.hide();
                location.reload();
            });
    })
    .catch(err => {
        Swal.fire('Error', 'Terjadi kesalahan', 'error');
        console.error(err);
    });
});

// Initialize DataTable jika tersedia
if (typeof $ !== 'undefined' && $.fn.dataTable) {
    $('#maintenanceTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
        }
    });
}
</script>
@endsection
