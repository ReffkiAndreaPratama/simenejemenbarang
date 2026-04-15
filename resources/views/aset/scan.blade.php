@extends('layouts.app')

@section('title','Scan QR Aset')

@section('content')

<div class="container-fluid">

<h4 class="mb-3">Scan QR Aset</h4>

<div class="card shadow-sm border-0">
<div class="card-body text-center">

<video id="preview" style="width:500px;height:350px;border:1px solid #ccc;"></video>

</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>

<script>

async function startScanner() {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ 
            video: { 
                facingMode: 'environment',
                width: { ideal: 1280 },
                height: { ideal: 720 }
            } 
        });
        
        const video = document.getElementById('preview');
        video.srcObject = stream;
        video.play();

        // Scan logic with jsQR
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        
        function scanLoop() {
            if (video.readyState === video.HAVE_ENOUGH_DATA) {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                ctx.drawImage(video, 0, 0);
                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                const code = jsQR(imageData.data, imageData.width, imageData.height);
                
                if (code) {
                    stream.getTracks().forEach(track => track.stop());
                    window.location.href = code.data;
                }
            }
            requestAnimationFrame(scanLoop);
        }
        scanLoop();
        
    } catch (err) {
        console.error('Kamera error:', err.name + ': ' + err.message);
        alert('Kamera Error: ' + err.name + '\nPesan: ' + err.message + '\n\n1. Refresh browser\n2. Coba HTTPS\n3. Tutup tab lain');
    }
}

document.addEventListener('DOMContentLoaded', startScanner);

</script>

@endsection