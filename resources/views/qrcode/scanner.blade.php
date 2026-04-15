@extends('layouts.app')

@section('title', 'QR Code Scanner')

@section('content')
<div class="container">
    <div class="row mb-4 justify-content-center">
        <div class="col-md-8">
            <h3 class="fw-bold mb-2 text-center">QR Code Aset Scanner</h3>
            <p class="text-muted text-center">Pindai QR code untuk mencari informasi aset dengan cepat</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <!-- Video untuk camera -->
                    <div id="scanner-container" style="position: relative; width: 100%; max-height: 400px; background: #f0f0f0; border-radius: 8px; overflow: hidden;">
                        <video id="scanner-video" style="width: 100%; height: auto;"></video>
                        <canvas id="canvas" style="display:none;"></canvas>
                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary" id="startBtn">
                            <i class="bi bi-camera"></i> Mulai Scan
                        </button>
                        <button class="btn btn-danger" id="stopBtn" style="display:none;">
                            <i class="bi bi-stop-circle"></i> Hentikan
                        </button>
                    </div>

                    <div class="mt-3">
                        <div class="form-group">
                            <label class="form-label">Atau masukkan kode aset:</label>
                            <input type="text" class="form-control" id="manualCode" placeholder="Cth: AST001">
                        </div>
                        <button class="btn btn-info w-100" onclick="searchManual()">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="fw-bold mb-0">📦 Hasil Scan</h6>
                </div>
                <div class="card-body" id="resultContainer" style="min-height: 300px;">
                    <p class="text-muted text-center">Hasil scan akan ditampilkan di sini</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Libraries -->
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const video = document.getElementById('scanner-video');
const canvas = document.getElementById('canvas');
const startBtn = document.getElementById('startBtn');
const stopBtn = document.getElementById('stopBtn');
const resultContainer = document.getElementById('resultContainer');

let scanning = false;
let stream = null;

startBtn.addEventListener('click', startScanning);
stopBtn.addEventListener('click', stopScanning);
document.getElementById('manualCode').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') searchManual();
});

async function startScanning() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ 
            video: { 
                facingMode: 'environment',
                width: { ideal: 1280 },
                height: { ideal: 720 }
            } 
        });
        
        video.srcObject = stream;
        video.play();
        
        scanning = true;
        startBtn.style.display = 'none';
        stopBtn.style.display = 'inline-block';
        
        scanFrame();
    } catch (err) {
        console.error('Failed to access camera:', err);
        Swal.fire('Error', 'Gagal mengakses kamera. Pastikan izin kamera diberikan.', 'error');
    }
}

function stopScanning() {
    scanning = false;
    video.pause();
    video.srcObject = null;
    
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }
    
    startBtn.style.display = 'inline-block';
    stopBtn.style.display = 'none';
}

function scanFrame() {
    if (!scanning) return;

    const context = canvas.getContext('2d');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    if (video.videoWidth > 0 && video.videoHeight > 0) {
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        const imageData = context.getImageData(0, 0, canvas.width, canvas.height);
        const code = jsQR(imageData.data, imageData.width, imageData.height);

        if (code) {
            console.log('QR Code detected:', code.data);
            const asetId = extractAsetId(code.data);
            
            if (asetId) {
                stopScanning();
                fetchAsetData(asetId);
            }
        }
    }

    requestAnimationFrame(scanFrame);
}

function extractAsetId(url) {
    // Extract ID dari URL format: /aset/123/detail
    const match = url.match(/\/aset\/(\d+)/);
    return match ? match[1] : null;
}

function searchManual() {
    const code = document.getElementById('manualCode').value.trim();
    if (!code) {
        Swal.fire('Error', 'Masukkan kode aset terlebih dahulu', 'error');
        return;
    }
    
    // Search by kode_aset
    searchByCode(code);
}

function searchByCode(code) {
    // Assume ada API endpoint untuk search by code
    fetch(`/api/aset/search?code=${code}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                displayResult(data.data);
            } else {
                Swal.fire('Tidak Ditemukan', 'Aset dengan kode ' + code + ' tidak ditemukan', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Terjadi kesalahan', 'error');
        });
}

function fetchAsetData(asetId) {
    fetch(`/qrcode/${asetId}/scan-result`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayResult(data.data);
            } else {
                Swal.fire('Error', 'Gagal memuat data aset', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Terjadi kesalahan', 'error');
        });
}

function displayResult(data) {
    const html = `
        <div class="alert alert-success" role="alert">
            ✓ Aset Ditemukan
        </div>
        
        <table class="table table-sm mb-3">
            <tr>
                <td class="fw-bold" style="width: 40%;">Kode Aset</td>
                <td>${data.kode_aset}</td>
            </tr>
            <tr>
                <td class="fw-bold">Barang</td>
                <td>${data.barang}</td>
            </tr>
            <tr>
                <td class="fw-bold">Ruangan</td>
                <td>${data.ruangan}</td>
            </tr>
            <tr>
                <td class="fw-bold">Kondisi</td>
                <td><span class="badge bg-info">${data.kondisi}</span></td>
            </tr>
            <tr>
                <td class="fw-bold">Jumlah</td>
                <td>${data.jumlah}</td>
            </tr>
            <tr>
                <td class="fw-bold">Status</td>
                <td><span class="badge bg-secondary">${data.status}</span></td>
            </tr>
        </table>
        
        <a href="${data.url}" class="btn btn-primary w-100">
            <i class="bi bi-eye"></i> Lihat Detail
        </a>
    `;
    
    resultContainer.innerHTML = html;
}
</script>

<style>
#scanner-video {
    object-fit: cover;
}
</style>
@endsection
