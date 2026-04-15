<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Jadwal Pemeliharaan</title>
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

        .stats {
            margin: 20px 0;
            display: table;
            width: 100%;
        }

        .stat-item {
            display: table-cell;
            width: 25%;
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .stat-item h4 {
            margin: 0;
            font-size: 12px;
            color: #666;
        }

        .stat-item .number {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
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

        .priority-high {
            color: red;
            font-weight: bold;
        }

        .priority-medium {
            color: orange;
            font-weight: bold;
        }

        .priority-low {
            color: green;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            font-size: 11px;
            color: #666;
            text-align: right;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            background: #ecf0f1;
            padding: 8px;
            margin-top: 15px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>LAPORAN JADWAL PEMELIHARAAN ASET</h1>
    <div class="meta">Periode: {{ now()->format('d/m/Y') }} - {{ now()->addMonths(3)->format('d/m/Y') }}</div>
    <div class="meta">Tanggal Laporan: {{ now()->format('d/m/Y H:i') }}</div>
</div>

<div class="stats">
    <div class="stat-item">
        <h4>Total Jadwal</h4>
        <div class="number">{{ count($maintenances) }}</div>
    </div>
    <div class="stat-item">
        <h4>Urgent</h4>
        <div class="number priority-high">{{ count(array_filter($maintenances, fn($m) => $m['priority'] === 'urgent')) }}</div>
    </div>
    <div class="stat-item">
        <h4>Terjadwal</h4>
        <div class="number priority-medium">{{ count(array_filter($maintenances, fn($m) => $m['priority'] === 'scheduled')) }}</div>
    </div>
    <div class="stat-item">
        <h4>Rutin</h4>
        <div class="number priority-low">{{ count(array_filter($maintenances, fn($m) => $m['priority'] === 'routine')) }}</div>
    </div>
</div>

@if(count(array_filter($maintenances, fn($m) => $m['priority'] === 'urgent')) > 0)
<div class="section-title">⚠️ PEMELIHARAAN URGENT</div>
<table>
    <thead>
        <tr>
            <th>Kode Aset</th>
            <th>Barang</th>
            <th>Lokasi</th>
            <th>Tanggal Jadwal</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($maintenances as $maintenance)
            @if($maintenance['priority'] === 'urgent')
            <tr>
                <td><strong>{{ $maintenance['kode_aset'] }}</strong></td>
                <td>{{ $maintenance['barang'] }}</td>
                <td>{{ $maintenance['ruangan'] }}</td>
                <td>{{ \Carbon\Carbon::parse($maintenance['scheduled_date'])->format('d/m/Y') }}</td>
                <td>{{ $maintenance['description'] ?? '-' }}</td>
            </tr>
            @endif
        @endforeach
    </tbody>
</table>
@endif

@if(count(array_filter($maintenances, fn($m) => $m['priority'] === 'scheduled')) > 0)
<div class="section-title">📋 PEMELIHARAAN TERJADWAL</div>
<table>
    <thead>
        <tr>
            <th>Kode Aset</th>
            <th>Barang</th>
            <th>Lokasi</th>
            <th>Tanggal Jadwal</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($maintenances as $maintenance)
            @if($maintenance['priority'] === 'scheduled')
            <tr>
                <td>{{ $maintenance['kode_aset'] }}</td>
                <td>{{ $maintenance['barang'] }}</td>
                <td>{{ $maintenance['ruangan'] }}</td>
                <td>{{ \Carbon\Carbon::parse($maintenance['scheduled_date'])->format('d/m/Y') }}</td>
                <td>{{ $maintenance['description'] ?? '-' }}</td>
            </tr>
            @endif
        @endforeach
    </tbody>
</table>
@endif

@if(count(array_filter($maintenances, fn($m) => $m['priority'] === 'routine')) > 0)
<div class="section-title">🔧 PEMELIHARAAN RUTIN</div>
<table>
    <thead>
        <tr>
            <th>Kode Aset</th>
            <th>Barang</th>
            <th>Lokasi</th>
            <th>Tanggal Jadwal</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($maintenances as $maintenance)
            @if($maintenance['priority'] === 'routine')
            <tr>
                <td>{{ $maintenance['kode_aset'] }}</td>
                <td>{{ $maintenance['barang'] }}</td>
                <td>{{ $maintenance['ruangan'] }}</td>
                <td>{{ \Carbon\Carbon::parse($maintenance['scheduled_date'])->format('d/m/Y') }}</td>
                <td>{{ $maintenance['description'] ?? '-' }}</td>
            </tr>
            @endif
        @endforeach
    </tbody>
</table>
@endif

<div class="footer">
    <p>Laporan ini berisi jadwal pemeliharaan untuk 3 bulan ke depan</p>
    <p style="margin-top: 20px;">Dihasilkan oleh Sistem Informasi Manajemen Aset</p>
</div>

</body>
</html>
