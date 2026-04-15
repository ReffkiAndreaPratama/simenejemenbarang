<div class="text-center">
    <h5 class="mb-3">{{ $aset->kode_aset }}</h5>
    <div class="mb-3" style="display: flex; justify-content: center;">
        {!! $qrCode !!}
    </div>
    <table class="table table-sm text-start">
        <tr>
            <td><strong>Barang:</strong></td>
            <td>{{ $aset->barang->nama_barang ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Ruangan:</strong></td>
            <td>{{ $aset->ruangan->nama_ruangan ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Kondisi:</strong></td>
            <td>{{ $aset->kondisi->nama_kondisi ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Jumlah:</strong></td>
            <td>{{ $aset->jumlah }}</td>
        </tr>
    </table>
</div>
