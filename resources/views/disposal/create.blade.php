@extends('layouts.app')

@section('title', 'Buat Permohonan Disposal')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('disposal.index') }}" class="btn btn-secondary btn-sm">
                ← Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Permohonan Disposal Aset</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('disposal.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Aset <span class="text-danger">*</span></label>
                            <select name="aset_id" class="form-select @error('aset_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Aset --</option>
                                @forelse($asets as $aset)
                                    <option value="{{ $aset->id }}" 
                                        data-kode="{{ $aset->kode_aset }}"
                                        data-barang="{{ $aset->barang->nama_barang ?? '-' }}"
                                        data-ruangan="{{ $aset->ruangan->nama_ruangan ?? '-' }}"
                                        data-kondisi="{{ $aset->kondisi->nama_kondisi ?? '-' }}">
                                        [{{ $aset->kode_aset }}] {{ $aset->barang->nama_barang ?? '-' }}
                                    </option>
                                @empty
                                    <option disabled>Tidak ada aset yang tersedia</option>
                                @endforelse
                            </select>
                            @error('aset_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Asset Info Preview -->
                        <div id="asetInfo" style="display: none;" class="mb-3">
                            <div class="alert alert-info">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Kode Aset:</strong> <span id="preview-kode" class="text-monospace"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Barang:</strong> <span id="preview-barang"></span>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <strong>Ruangan:</strong> <span id="preview-ruangan"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Kondisi:</strong> <span id="preview-kondisi"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Alasan Disposal <span class="text-danger">*</span></label>
                            <select name="disposal_reason" class="form-select @error('disposal_reason') is-invalid @enderror" required>
                                <option value="">-- Pilih Alasan --</option>
                                <option value="rusak_berat">Rusak Berat / Tidak Dapat Diperbaiki</option>
                                <option value="ketinggalan_zaman">Ketinggalan Zaman / Obsolete</option>
                                <option value="tidak_ekonomis">Tidak Ekonomis untuk Diperbaiki</option>
                                <option value="hilang">Hilang</option>
                                <option value="akhir_umur_pakai">Akhir Umur Pakai</option>
                                <option value="tidak_terpakai">Tidak Terpakai Lagi</option>
                                <option value="kelebihan_stok">Kelebihan Stok</option>
                                <option value="alasan_lain">Alasan Lain</option>
                            </select>
                            @error('disposal_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan Disposal</label>
                            <textarea name="disposal_notes" class="form-control @error('disposal_notes') is-invalid @enderror" rows="4" placeholder="Masukkan catatan atau keterangan tentang disposal aset ini..."></textarea>
                            <small class="form-text text-muted">Opsional: Berikan informasi tambahan seperti nomor invoice, tanggal pemeriksaan, atau nama teknisi yang memverifikasi kerusakan</small>
                            @error('disposal_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input @error('acknowledge') is-invalid @enderror" type="checkbox" name="acknowledge" id="acknowledge" required>
                                <label class="form-check-label" for="acknowledge">
                                    Saya memahami bahwa aset ini akan memasuki status <strong>Pending Disposal</strong> dan memerlukan persetujuan dari pimpinan sebelum akhirnya di-dispose
                                </label>
                                @error('acknowledge')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Ajukan Disposal
                            </button>
                            <a href="{{ route('disposal.index') }}" class="btn btn-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0">ℹ️ Informasi Proses Disposal</h6>
                </div>
                <div class="card-body">
                    <ol style="font-size: 13px; line-height: 1.8;">
                        <li><strong>Pengajuan:</strong> Anda mengajukan permohonan disposal untuk aset yang sudah tidak dapat digunakan</li>
                        <li><strong>Pending:</strong> Aset akan masuk ke status "Pending Disposal" dan menunggu persetujuan dari admin/pimpinan</li>
                        <li><strong>Persetujuan:</strong> Admin/Pimpinan akan mereview dan memberikan persetujuan atau penolakan</li>
                        <li><strong>Disposal:</strong> Jika disetujui, aset akan di-dispose dan tidak akan muncul di laporan aktif lagi</li>
                        <li><strong>Restore:</strong> Jika diperlukan, aset yang sudah di-dispose dapat di-restore kembali ke status aktif</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">Panduan Pengisian</h6>
                </div>
                <div class="card-body" style="font-size: 12px; line-height: 1.7;">
                    <p><strong>1. Pilih Aset:</strong><br>Cari dan pilih aset yang akan di-dispose dari daftar dropdown</p>
                    
                    <hr>
                    
                    <p><strong>2. Alasan Disposal:</strong><br>Pilih alasan yang paling sesuai untuk disposal aset ini. Jika alasan tidak tersedia, pilih "Alasan Lain" dan jelaskan di catatan</p>
                    
                    <hr>
                    
                    <p><strong>3. Catatan:</strong><br>Tambahkan informasi penting seperti evaluasi kondisi, tanggal pemeriksaan, atau rekomendasi dari teknisi</p>
                    
                    <hr>
                    
                    <p><strong>4. Persetujuan:</strong><br>Centang checkbox untuk mengonfirmasi bahwa Anda memahami proses approval yang akan dilakukan</p>
                    
                    <hr>
                    
                    <p class="text-muted mb-0"><strong>Catatan:</strong> Pastikan aset yang akan di-dispose sudah dikonfirmasi kondisinya dan tidak dapat diperbaiki lagi.</p>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0">⚠️ Peringatan</h6>
                </div>
                <div class="card-body" style="font-size: 12px;">
                    <p class="mb-2">Proses disposal tidak dapat dibatalkan setelah persetujuan. Pastikan Anda sudah:</p>
                    <ul style="margin-bottom: 0; padding-left: 15px;">
                        <li>Memeriksa kondisi aset dengan teliti</li>
                        <li>Mengkonfirmasi dengan pemilik</li>
                        <li>Mencatat nomor referensi atau invoice jika ada</li>
                        <li>Memiliki bukti bahwa aset tidak dapat digunakan lagi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const asetSelect = document.querySelector('select[name="aset_id"]');
    const asetInfo = document.getElementById('asetInfo');
    
    asetSelect.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        if (this.value) {
            document.getElementById('preview-kode').textContent = selected.dataset.kode;
            document.getElementById('preview-barang').textContent = selected.dataset.barang;
            document.getElementById('preview-ruangan').textContent = selected.dataset.ruangan;
            document.getElementById('preview-kondisi').textContent = selected.dataset.kondisi;
            asetInfo.style.display = 'block';
        } else {
            asetInfo.style.display = 'none';
        }
    });
});
</script>
@endpush
@endsection
