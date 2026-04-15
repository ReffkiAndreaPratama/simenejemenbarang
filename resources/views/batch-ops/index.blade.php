@extends('layouts.app')

@section('title', 'Batch Operations')

@section('content')

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Batch Operations</h2>
            <p class="text-muted">Update multiple assets sekaligus</p>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- LEFT - SELECTION & PREVIEW -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Pilih Aset</h5>
                </div>
                <div class="card-body">
                    <!-- Quick Filter -->
                    <div class="mb-3">
                        <input type="text" id="searchAsset" class="form-control" placeholder="Cari aset...">
                    </div>

                    <!-- Asset List -->
                    <div style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-hover table-sm">
                            <tbody id="assetList">
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <div class="input-group">
                            <input type="checkbox" id="selectAll" class="form-check-input">
                            <label class="form-check-label ms-2">Pilih Semua</label>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            <span id="selectedCount">0</span> aset dipilih
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT - BATCH OPERATIONS -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Operasi Batch</h5>
                </div>
                <div class="card-body">
                    <form id="batchForm">
                        @csrf

                        <!-- Operation Type -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Operasi</label>
                            <select id="operation" class="form-select" required>
                                <option value="">-- Pilih Operasi --</option>
                                <option value="status">Ubah Status</option>
                                <option value="kondisi">Ubah Kondisi</option>
                                <option value="ruangan">Pindahkan ke Ruangan</option>
                                <option value="delete">Hapus / Archive</option>
                            </select>
                        </div>

                        <!-- Value Selection -->
                        <div class="mb-3" id="valueContainer" style="display: none;">
                            <label class="form-label fw-bold">Nilai Baru</label>
                            <select id="value" class="form-select">
                                <option value="">-- Pilih --</option>
                            </select>
                        </div>

                        <!-- Confirmation -->
                        <div class="alert alert-warning d-none" id="confirmAlert">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Konfirmasi:</strong> Anda akan mengubah <span id="confirmCount">0</span> aset
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                <i class="fas fa-check"></i> Lakukan Operasi
                            </button>
                        </div>
                    </form>

                    <!-- Preview -->
                    <div class="mt-4 pt-3 border-top" id="previewSection" style="display: none;">
                        <h6 class="mb-2">Preview Aset yang Akan Diubah</h6>
                        <div id="preview" style="max-height: 300px; overflow-y: auto;">
                            <!-- Preview items loaded via JS -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadAssets();
    setupEventListeners();
});

function loadAssets() {
    // In real implementation, fetch from API
    // For now, show placeholder
}

function setupEventListeners() {
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('input[name="aset_ids"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateSelectedCount();
    });

    document.getElementById('operation').addEventListener('change', function() {
        const valueContainer = document.getElementById('valueContainer');
        if (this.value) {
            valueContainer.style.display = 'block';
            loadOperationValues(this.value);
        } else {
            valueContainer.style.display = 'none';
        }
    });

    document.getElementById('batchForm').addEventListener('submit', function(e) {
        e.preventDefault();
        if (confirm('Apakah Anda yakin ingin melakukan operasi ini?')) {
            this.submit();
        }
    });
}

function updateSelectedCount() {
    const selected = document.querySelectorAll('input[name="aset_ids"]:checked').length;
    document.getElementById('selectedCount').textContent = selected;
    document.getElementById('submitBtn').disabled = selected === 0;
    document.getElementById('confirmCount').textContent = selected;
    
    if (selected > 0) {
        document.getElementById('confirmAlert').classList.remove('d-none');
    }
}

function loadOperationValues(operation) {
    const select = document.getElementById('value');
    select.innerHTML = '<option value="">-- Pilih --</option>';

    // In real implementation, fetch from API
    if (operation === 'status') {
        select.innerHTML += '<option value="aktif">Aktif</option><option value="maintenance">Maintenance</option>';
    } else if (operation === 'kondisi') {
        select.innerHTML += '<option value="1">Baik</option><option value="2">Rusak</option>';
    }
}
</script>

@endsection
