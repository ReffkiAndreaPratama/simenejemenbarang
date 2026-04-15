@extends('layouts.app')

@section('title', 'Custom Label Generator')

@section('content')

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Custom Label Generator</h2>
            <p class="text-muted">Buat dan sesuaikan label barcode sesuai kebutuhan</p>
        </div>
    </div>

    <div class="row">
        <!-- LEFT SIDE - SETTINGS -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Pengaturan Label</h5>

                    <form id="labelForm">
                        <!-- Template Size -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Ukuran Template</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="size" id="sizeSmall" value="small" checked>
                                <label class="btn btn-outline-primary btn-sm" for="sizeSmall">Kecil</label>

                                <input type="radio" class="btn-check" name="size" id="sizeMedium" value="medium">
                                <label class="btn btn-outline-primary btn-sm" for="sizeMedium">Medium</label>

                                <input type="radio" class="btn-check" name="size" id="sizeLarge" value="large">
                                <label class="btn btn-outline-primary btn-sm" for="sizeLarge">Besar</label>
                            </div>
                        </div>

                        <!-- QR Code Size -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Ukuran QR Code</label>
                            <input type="range" class="form-range" id="qrSize" min="50" max="300" value="100" step="10">
                            <small class="text-muted">Nilai: <span id="qrSizeValue">100</span>px</small>
                        </div>

                        <!-- Font Size -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Ukuran Font</label>
                            <select class="form-select form-select-sm" id="fontSize">
                                <option value="12">Kecil (12px)</option>
                                <option value="14" selected>Normal (14px)</option>
                                <option value="16">Sedang (16px)</option>
                                <option value="18">Besar (18px)</option>
                            </select>
                        </div>

                        <!-- Border Style -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Gaya Border</label>
                            <select class="form-select form-select-sm" id="borderStyle">
                                <option value="none">Tanpa Border</option>
                                <option value="solid" selected>Solid</option>
                                <option value="dashed">Dashed</option>
                                <option value="dotted">Dotted</option>
                            </select>
                        </div>

                        <!-- Include Info -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Informasi yang Ditampilkan</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="showCode" checked>
                                <label class="form-check-label small" for="showCode">Kode Aset</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="showItem">
                                <label class="form-check-label small" for="showItem">Nama Barang</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="showRoom">
                                <label class="form-check-label small" for="showRoom">Ruangan</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="showStatus">
                                <label class="form-check-label small" for="showStatus">Status</label>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-primary btn-sm" id="updatePreview">
                                <i class="fas fa-redo"></i> Perbarui Preview
                            </button>
                            <button type="button" class="btn btn-success btn-sm" id="generatePdf">
                                <i class="fas fa-download"></i> Generate PDF
                            </button>
                        </div>
                    </form>

                    <!-- Download Options -->
                    <div class="mt-3 pt-3 border-top">
                        <h6 class="small fw-bold mb-2">Export Sebagai</h6>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-file-pdf"></i> PDF
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-file-csv"></i> CSV
                            </button>
                            <button type="button" class="btn btn-outline-warning btn-sm">
                                <i class="fas fa-file-image"></i> PNG
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE - PREVIEW -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Preview Label</h5>
                </div>
                <div class="card-body text-center" style="min-height: 500px; background: #f8f9fa;">
                    <div id="labelPreview" class="d-inline-block"
                        style="background: white; padding: 20px; border: 2px solid #dee2e6; border-radius: 4px;">
                        <!-- Preview akan diperbarui dengan JavaScript -->
                        <div style="width: 200px; height: 250px; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 2px dashed #ccc;">
                            <div style="width: 100px; height: 100px; background: #f0f0f0; margin-bottom: 10px; display: flex; align-items: center; justify-content: center; color: #999;">
                                QR Code
                            </div>
                            <small>AS-001</small>
                            <small class="text-muted">Device Name</small>
                        </div>
                    </div>

                    <!-- Print Instructions -->
                    <div class="mt-4 text-muted">
                        <p class="small">
                            <i class="fas fa-info-circle"></i>
                            Pastikan ukuran kertas sesuai dengan template yang dipilih
                        </p>
                    </div>
                </div>
            </div>

            <!-- Asset Selection for Batch Processing -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Pilih Aset untuk Batch Label</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">Filter</span>
                            <input type="text" class="form-control" id="searchAsset" placeholder="Cari aset...">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <div style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="30">
                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                    </th>
                                    <th>Kode Aset</th>
                                    <th>Barang</th>
                                    <th>Ruangan</th>
                                </tr>
                            </thead>
                            <tbody id="assetList">
                                <!-- Assets akan dimuat dari database -->
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <small class="text-muted">
                            <span id="selectedCount">0</span> aset dipilih
                        </small>
                        <div class="d-grid gap-2 mt-2">
                            <button type="button" class="btn btn-success btn-sm" id="generateBatchPdf">
                                <i class="fas fa-print"></i> Generate Label untuk Aset Terpilih
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Update QR size display
    document.getElementById('qrSize').addEventListener('input', function() {
        document.getElementById('qrSizeValue').textContent = this.value;
    });

    // Update preview
    document.getElementById('updatePreview').addEventListener('click', function() {
        // Logic untuk update preview
        Swal.fire({
            icon: 'success',
            title: 'Preview Diperbarui',
            timer: 1500
        });
    });

    // Generate PDF
    document.getElementById('generatePdf').addEventListener('click', function() {
        const formData = new FormData(document.getElementById('labelForm'));
        // Send to server to generate PDF
    });

    // Select all checkbox
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('input[name="asset_ids[]"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    // Update selected count
    function updateSelectedCount() {
        const selected = document.querySelectorAll('input[name="asset_ids[]"]:checked').length;
        document.getElementById('selectedCount').textContent = selected;
    }

    // Add event listeners to asset checkboxes
    document.addEventListener('change', function(e) {
        if (e.target.name === 'asset_ids[]') {
            updateSelectedCount();
        }
    });

    // Generate batch PDF
    document.getElementById('generateBatchPdf').addEventListener('click', function() {
        const selected = document.querySelectorAll('input[name="asset_ids[]"]:checked');
        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih Minimal 1 Aset',
                text: 'Mohon pilih aset yang akan dibuat label-nya'
            });
            return;
        }

        // Submit form
        console.log('Generating PDF for', selected.length, 'assets');
    });

    // Load assets on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Fetch assets from server
        console.log('Loading assets...');
    });
</script>

@endsection
