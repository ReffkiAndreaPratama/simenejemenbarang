<!DOCTYPE html>
<html>
<head>
    <title>Laporan Aset Barang Kantor RBTV</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #1e293b;
            font-size: 20px;
            margin-bottom: 5px;
        }
        .header p {
            color: #64748b;
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid #dee2e6;
        }
        th {
            background-color: #3b82f6;
            color: white;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .status-aktif { background-color: #d1fae5; color: #065f46; }
        .status-rusak { background-color: #fee2e2; color: #991b1b; }
        .status-dipinjam { background-color: #fef3c7; color: #92400e; }
        .total-count {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-top: 20px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #6b7280;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 LAPORAN DATA ASET BARANG KANTOR</h1>
        <p>RBTV Bengkulu - {{ date('d F Y') }}</p>
    </div>

    <h3 style="color: #1e293b; margin-bottom: 20px;">Daftar Aset Lengkap</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Aset</th>
                <th>Nama Barang</th>
                <th>Ruangan</th>
                <th>Kondisi</th>
                <th>Status</th>
                <th>Tanggal Perolehan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($aset as $index => $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $item->kode_aset ?? 'N/A' }}</strong></td>
                    <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $item->ruangan->nama_ruangan ?? '-' }}</td>
                    <td>{{ $item->kondisi->nama_kondisi ?? '-' }}</td>
                    <td class="status-{{ $item->status }}">{{ ucfirst($item->status ?? 'unknown') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_perolehan)->format('d/m/Y') }}</td>
                    <td><strong>{{ $item->jumlah }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #6b7280;">
                        Belum ada data aset
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-count">
        <h3>Total Aset: {{ $aset->count() }}</h3>
        <p>Dicetak pada {{ date('d F Y H:i:s') }}</p>
    </div>

    <div class="footer">
        <p>Laporan ini dihasilkan otomatis oleh Sistem Informasi Manajemen Aset RBTV Bengkulu</p>
        <p>Sistem versi 1.0 - Dicetak dari browser</p>
    </div>
</body>
</html>
