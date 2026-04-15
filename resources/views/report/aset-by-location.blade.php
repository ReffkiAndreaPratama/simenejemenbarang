<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Aset per Lokasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        h1 {
            font-size: 18px;
            margin: 5px 0;
        }

        .meta {
            font-size: 12px;
            color: #666;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #2c3e50;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 13px;
            font-weight: bold;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            font-size: 12px;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .footer {
            margin-top: 30px;
            font-size: 11px;
            color: #666;
            text-align: right;
        }

        .status-baik {
            color: green;
            font-weight: bold;
        }

        .status-rusak {
            color: red;
            font-weight: bold;
        }

        .status-perlu {
            color: orange;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>LAPORAN ASET PER LOKASI</h1>
    <div class="meta">Ruangan: <strong>{{ $ruangan->nama_ruangan ?? 'Semua' }}</strong></div>
    <div class="meta">Tanggal: {{ now()->format('d/m/Y H:i') }}</div>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Aset</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Status</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($asets as $idx => $aset)
        <tr>
            <td>{{ $idx + 1 }}</td>
            <td>{{ $aset->kode_aset }}</td>
            <td>{{ $aset->barang->nama_barang ?? '-' }}</td>
            <td>{{ $aset->barang->kategori->nama_kategori ?? '-' }}</td>
            <td>{{ $aset->jumlah }}</td>
            <td>
                <span class="status-{{ strtolower(str_replace(' ', '', $aset->kondisi->nama_kondisi ?? '')) }}">
                    {{ $aset->kondisi->nama_kondisi ?? '-' }}
                </span>
            </td>
            <td>{{ ucfirst($aset->status) }}</td>
            <td>{{ $aset->keterangan ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="8" style="text-align: center; color: #999;">Tidak ada data aset</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    <p>Total Aset: <strong>{{ count($asets) }}</strong></p>
    <p style="margin-top: 20px;">Dihasilkan oleh Sistem Informasi Manajemen Aset</p>
</div>

</body>
</html>
