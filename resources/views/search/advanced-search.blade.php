@extends('layouts.app')

@section('title', 'Advanced Search')

@section('content')

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Pencarian Lanjutan Aset</h2>
            <p class="text-muted">Cari aset dengan multiple filter</p>
        </div>
    </div>

    <!-- SEARCH FORM -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <!-- Keyword Search -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Cari Keyword</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                        placeholder="Kode/Nama Barang/Ruangan" value="{{ request('search') }}">
                </div>

                <!-- Kategori Filter -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Kategori</label>
                    <select name="kategori_id" class="form-select form-select-sm">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Ruangan Filter -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Ruangan</label>
                    <select name="ruangan_id" class="form-select form-select-sm">
                        <option value="">-- Semua Ruangan --</option>
                        @foreach($ruangans as $ruangan)
                            <option value="{{ $ruangan->id }}" @selected(request('ruangan_id') == $ruangan->id)>
                                {{ $ruangan->nama_ruangan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Kondisi Filter -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Kondisi</label>
                    <select name="kondisi_id" class="form-select form-select-sm">
                        <option value="">-- Semua Kondisi --</option>
                        @foreach($kondisis as $kondisi)
                            <option value="{{ $kondisi->id }}" @selected(request('kondisi_id') == $kondisi->id)>
                                {{ $kondisi->nama_kondisi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Semua Status --</option>
                        <option value="aktif" @selected(request('status') == 'aktif')>Aktif</option>
                        <option value="maintenance" @selected(request('status') == 'maintenance')>Maintenance</option>
                        <option value="inactive" @selected(request('status') == 'inactive')>Inactive</option>
                    </select>
                </div>

                <!-- Maintenance Status Filter -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Status Maintenance</label>
                    <select name="maintenance_status" class="form-select form-select-sm">
                        <option value="">-- Semua Status --</option>
                        <option value="urgent" @selected(request('maintenance_status') == 'urgent')>Urgent</option>
                        <option value="pending" @selected(request('maintenance_status') == 'pending')>Pending</option>
                        <option value="normal" @selected(request('maintenance_status') == 'normal')>Normal</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-md-3">
                    <div class="d-grid gap-2 pt-4">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <a href="{{ route('search.index') }}" class="btn btn-secondary btn-sm">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- RESULTS -->
    @if($searched)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-list"></i> Hasil Pencarian
                    <span class="badge bg-primary">{{ $totalResults }} hasil</span>
                </h5>
            </div>

            <div class="card-body">
                @if($asets->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="10%">Kode Aset</th>
                                    <th width="20%">Barang</th>
                                    <th width="15%">Ruangan</th>
                                    <th width="12%">Kategori</th>
                                    <th width="12%">Kondisi</th>
                                    <th width="12%">Status</th>
                                    <th width="19%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($asets as $aset)
                                    <tr>
                                        <td>
                                            <strong>{{ $aset->kode_aset }}</strong>
                                        </td>
                                        <td>{{ $aset->barang->nama_barang ?? '-' }}</td>
                                        <td>{{ $aset->ruangan->nama_ruangan ?? '-' }}</td>
                                        <td>{{ $aset->barang->kategori->nama_kategori ?? '-' }}</td>
                                        <td>
                                            @php
                                                $conditionColors = [
                                                    'Baik' => 'success',
                                                    'Rusak' => 'danger',
                                                    'Perlu Perbaikan' => 'warning'
                                                ];
                                                $color = $conditionColors[$aset->kondisi->nama_kondisi] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $color }}">
                                                {{ $aset->kondisi->nama_kondisi ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($aset->status === 'aktif')
                                                <span class="badge bg-success">Aktif</span>
                                            @elseif($aset->status === 'maintenance')
                                                <span class="badge bg-warning">Maintenance</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('aset.show', $aset->id) }}" class="btn btn-sm btn-primary" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('aset.edit', $aset->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-3">
                        {{ $asets->links() }}
                    </div>
                @else
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-search"></i> Tidak ada hasil yang ditemukan dengan filter yang dipilih
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="alert alert-info text-center">
            <i class="fas fa-search"></i> Masukkan filter dan klik "Cari" untuk mencari aset
        </div>
    @endif
</div>

@endsection
