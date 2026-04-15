@extends('layouts.app')
@section('title', 'Asset Disposal')
@section('content')

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Manajemen Disposal Aset</h2>
            <p class="text-muted">Kelola proses disposal/penghapusan aset lama</p>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- SUMMARY CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">ASET AKTIF</small>
                <h3 class="fw-bold">{{ $active }}</h3>
                <small class="text-success">Masih dalam penggunaan</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">MENUNGGU PERSETUJUAN</small>
                <h3 class="fw-bold text-warning">{{ $pending }}</h3>
                <small class="text-warning">Pending disposal</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">SUDAH DIDISPOSAL</small>
                <h3 class="fw-bold text-danger">{{ $disposed }}</h3>
                <small class="text-danger">Sudah dihapus</small>
            </div>
        </div>
    </div>

    <!-- DISPOSAL LIST -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0">Daftar Disposal</h5>
        </div>

        <div class="card-body">
            @if($disposals->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="12%">Kode Aset</th>
                                <th width="18%">Barang</th>
                                <th width="15%">Ruangan</th>
                                <th width="15%">Status</th>
                                <th width="15%">Alasan</th>
                                <th width="25%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($disposals as $aset)
                                <tr>
                                    <td><strong>{{ $aset->kode_aset }}</strong></td>
                                    <td>{{ $aset->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $aset->ruangan->nama_ruangan ?? '-' }}</td>
                                    <td>
                                        @if($aset->disposal_status === 'pending_disposal')
                                            <span class="badge bg-warning">Pending Approval</span>
                                        @elseif($aset->disposal_status === 'disposed')
                                            <span class="badge bg-danger">Disposed</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($aset->disposal_status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ Str::limit($aset->disposal_reason, 20) }}</small>
                                    </td>
                                    <td>
                                        @if($aset->disposal_status === 'pending_disposal')
                                            <form action="{{ route('disposal.approve', $aset->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve disposal?')">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>
                                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $aset->id }}">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        @elseif($aset->disposal_status === 'disposed')
                                            <small class="text-muted">
                                                Disetujui: {{ $aset->disposal_approval_by ?? '-' }}<br>
                                                {{ $aset->disposed_at->format('d/m/Y H:i') }}
                                            </small>
                                            <form action="{{ route('disposal.restore', $aset->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-info" onclick="return confirm('Restore asset?')">
                                                    <i class="fas fa-undo"></i> Restore
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $disposals->links() }}
            @else
                <div class="alert alert-info text-center">
                    <i class="fas fa-inbox"></i> Tidak ada disposal pending
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modals -->
@foreach($disposals as $aset)
    @if($aset->disposal_status === 'pending_disposal')
        <div class="modal fade" id="rejectModal{{ $aset->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tolak Disposal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('disposal.reject', $aset->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <p>Aset: <strong>{{ $aset->kode_aset }}</strong></p>
                            <div class="mb-3">
                                <label class="form-label">Alasan Penolakan</label>
                                <textarea name="rejection_reason" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Tolak Disposal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach

@endsection
