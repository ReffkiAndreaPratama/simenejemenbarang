@extends('layouts.app')

@section('title', 'Generate Label & Barcode')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-2">Generate Label & Barcode</h3>
            <p class="text-muted">Buat label barcode untuk semua aset atau yang dipilih</p>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-end">
                <div class="col-md-6">
                    <label class="form-label">Pilih Template Label</label>
                    <select class="form-control" id="templateSelect">
                        <option value="small">Kecil (4cm x 5cm, 24 per halaman)</option>
                        <option value="medium" selected>Sedang (5cm x 7cm, 12 per halaman)</option>
                        <option value="large">Besar (8cm x 10cm, 6 per halaman)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jumlah Aset: <strong id="selectedCount">{{ $aset->count() }}</strong></label>
                </div>
            </div>

            <hr>

            <div class="row g-2">
                <div class="col-auto">
                    <button class="btn btn-primary" id="printBtn">
                        <i class="bi bi-printer"></i> Print Label PDF
                    </button>
                </div>
                <div class="col-auto">
                    <button class="btn btn-success" id="downloadZipBtn">
                        <i class="bi bi-download"></i> Download QR (ZIP)
                    </button>
                </div>
                <div class="col-auto">
                    <button class="btn btn-info" id="exportCsvBtn">
                        <i class="bi bi-file-earmark-csv"></i> Export CSV
                    </button>
                </div>
                <div class="col-auto">
                    <button class="btn btn-secondary" id="selectAllBtn">
                        <i class="bi bi-check-all"></i> Pilih Semua
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table with Checkboxes -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-light">
            <h6 class="fw-bold mb-0">📋 Daftar Aset untuk Label</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="asetTable">
                    <thead class="table-light">
                        <tr>
                            <th width="50">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th>Kode Aset</th>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th>Ruangan</th>
                            <th>Kondisi</th>
                            <th>Jumlah</th>
                            <th>Preview</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($aset as $item)
                        <tr>
                            <td>
                                <input type="checkbox" class="form-check-input aset-checkbox" value="{{ $item->id }}">
                            </td>
                            <td class="fw-bold">{{ $item->kode_aset }}</td>
                            <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $item->barang->kategori->nama_kategori ?? '-' }}</td>
                            <td>{{ $item->ruangan->nama_ruangan ?? '-' }}</td>
                            <td>
                                <span class="badge bg-info">{{ $item->kondisi->nama_kondisi ?? '-' }}</span>
                            </td>
                            <td>{{ $item->jumlah }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-info" onclick="previewBarcode({{ $item->id }})">
                                    <i class="bi bi-eye"></i>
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

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" size="lg">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Barcode</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" id="previewContent">
                <p class="text-muted">Loading...</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));

// Select all checkbox
document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('.aset-checkbox').forEach(cb => cb.checked = this.checked);
    updateSelectedCount();
});

// Update count when individual checkbox changes
document.querySelectorAll('.aset-checkbox').forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});

function updateSelectedCount() {
    const count = document.querySelectorAll('.aset-checkbox:checked').length;
    document.getElementById('selectedCount').textContent = count || '{{ $aset->count() }}';
}

function getSelectedIds() {
    const ids = [];
    document.querySelectorAll('.aset-checkbox:checked').forEach(cb => {
        ids.push(cb.value);
    });
    return ids.length > 0 ? ids : Array.from(document.querySelectorAll('.aset-checkbox')).map(cb => cb.value);
}

document.getElementById('printBtn').addEventListener('click', function() {
    const template = document.getElementById('templateSelect').value;
    const ids = getSelectedIds();
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/barcode/generate-pdf';
    form.innerHTML = `
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="hidden" name="ids" value='${JSON.stringify(ids)}'>
    `;
    document.body.appendChild(form);
    form.submit();
    form.remove();
});

document.getElementById('downloadZipBtn').addEventListener('click', function() {
    const ids = getSelectedIds();
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/barcode/download-zip';
    form.innerHTML = `
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="hidden" name="ids" value='${JSON.stringify(ids)}'>
    `;
    document.body.appendChild(form);
    form.submit();
    form.remove();
});

document.getElementById('exportCsvBtn').addEventListener('click', function() {
    window.location.href = '/barcode/export-csv';
});

function previewBarcode(asetId) {
    fetch(`/barcode/${asetId}/preview`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('previewContent').innerHTML = html;
            previewModal.show();
        });
}
</script>
@endsection
