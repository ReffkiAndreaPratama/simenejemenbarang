@extends('layouts.app')

@section('title', 'Template Label')

@section('content')

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Template Label Barcode</h2>
            <p class="text-muted">Pilih ukuran dan format template untuk mencetak label barcode</p>
        </div>
    </div>

    <div class="row g-3">
        <!-- SMALL TEMPLATE 4x5 CM -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-qrcode fa-3x text-primary"></i>
                    </div>
                    <h5 class="card-title">Template Kecil</h5>
                    <p class="text-muted small">4cm × 5cm</p>
                    <p class="small">
                        Format: QR Code + Kode Aset<br>
                        Cocok untuk: Label kecil, stiker
                    </p>
                    <div class="mt-3">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                            data-bs-target="#previewSmall">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                        <button type="button" class="btn btn-success btn-sm" onclick="selectTemplate('small')">
                            <i class="fas fa-check"></i> Pilih
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MEDIUM TEMPLATE 5x7 CM -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-qrcode fa-4x text-success"></i>
                    </div>
                    <h5 class="card-title">Template Medium</h5>
                    <p class="text-muted small">5cm × 7cm</p>
                    <p class="small">
                        Format: QR Code + Info Aset<br>
                        Cocok untuk: Label standar, kertas ukuran A4
                    </p>
                    <div class="mt-3">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                            data-bs-target="#previewMedium">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                        <button type="button" class="btn btn-success btn-sm" onclick="selectTemplate('medium')">
                            <i class="fas fa-check"></i> Pilih
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- LARGE TEMPLATE 8x10 CM -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-qrcode fa-5x text-warning"></i>
                    </div>
                    <h5 class="card-title">Template Besar</h5>
                    <p class="text-muted small">8cm × 10cm</p>
                    <p class="small">
                        Format: QR Code + Detail Lengkap<br>
                        Cocok untuk: Label besar, papan informasi
                    </p>
                    <div class="mt-3">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                            data-bs-target="#previewLarge">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                        <button type="button" class="btn btn-success btn-sm" onclick="selectTemplate('large')">
                            <i class="fas fa-check"></i> Pilih
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RECOMMENDED TEMPLATES -->
    <div class="row mt-5">
        <div class="col-12">
            <h5 class="fw-bold mb-3">Template Populer</h5>
        </div>
    </div>

    <div class="row g-3">
        <!-- MINIMAL TEMPLATE -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Minimal (QR Code Only)</h6>
                    <p class="text-muted small mb-2">Hanya menampilkan QR code, cocok untuk aset dengan ruang terbatas</p>
                    <div class="bg-light p-3 rounded mb-2" style="height: 120px; display: flex; align-items: center; justify-content: center;">
                        <div style="width: 80px; height: 80px; background: #f0f0f0; border: 1px solid #ddd; display: flex; align-items: center; justify-content: center;">
                            <small>QR</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm w-100"
                        onclick="selectTemplate('minimal')">
                        Gunakan Template Ini
                    </button>
                </div>
            </div>
        </div>

        <!-- DETAILED TEMPLATE -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Detail (QR + Info Lengkap)</h6>
                    <p class="text-muted small mb-2">Menampilkan QR code beserta informasi aset yang detail</p>
                    <div class="bg-light p-3 rounded mb-2" style="height: 120px; overflow: hidden;">
                        <small>
                            <div style="text-align: center;">
                                <div style="width: 50px; height: 50px; background: #f0f0f0; margin: 0 auto 5px; border: 1px solid #ddd;">QR</div>
                                <strong>ASSET ID</strong><br>
                                <span style="font-size: 10px;">Device | Room | Status</span>
                            </div>
                        </small>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm w-100"
                        onclick="selectTemplate('detailed')">
                        Gunakan Template Ini
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- PREVIEW MODALS -->

    <!-- Small Preview -->
    <div class="modal fade" id="previewSmall" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Template Kecil (4 × 5 cm)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div style="width: 150px; height: 187px; border: 2px dashed #dee2e6; padding: 10px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                        <div style="width: 80px; height: 80px; background: #f0f0f0; margin-bottom: 8px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #999;">QR</div>
                        <small style="font-weight: bold;">AS-001</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Medium Preview -->
    <div class="modal fade" id="previewMedium" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Template Medium (5 × 7 cm)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div style="width: 188px; height: 262px; border: 2px dashed #dee2e6; padding: 12px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                        <div style="width: 100px; height: 100px; background: #f0f0f0; margin-bottom: 8px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #999;">QR</div>
                        <strong>AS-001</strong>
                        <small class="text-muted">Laptop Dell</small>
                        <small class="text-muted">Ruang 101</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Large Preview -->
    <div class="modal fade" id="previewLarge" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Template Besar (8 × 10 cm)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div style="width: 240px; height: 300px; border: 2px dashed #dee2e6; padding: 15px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                        <div style="width: 120px; height: 120px; background: #f0f0f0; margin-bottom: 10px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #999;">QR</div>
                        <strong style="font-size: 16px;">AS-001</strong>
                        <small class="text-muted">Laptop Dell Inspiron</small>
                        <small class="text-muted">Ruang Koordinator</small>
                        <small class="text-muted" style="margin-top: 5px;">Status: Aktif</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function selectTemplate(template) {
        // Redirect to barcode index with selected template
        window.location.href = '{{ route("barcode.index") }}?template=' + template;
    }
</script>

@endsection
