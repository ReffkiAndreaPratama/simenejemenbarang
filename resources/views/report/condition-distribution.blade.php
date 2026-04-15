<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Distribusi Kondisi Aset</title>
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

        .summary {
            margin: 20px 0;
            display: table;
            width: 100%;
        }

        .summary-item {
            display: table-cell;
            width: 33.33%;
            padding: 15px;
            border: 1px solid #ddd;
            vertical-align: middle;
            text-align: center;
        }

        .summary-item h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #333;
        }

        .summary-item .value {
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
        }

        .summary-item .percentage {
            font-size: 12px;
            color: #666;
        }

        .baik { background: #d4edda; color: green; }
        .rusak { background: #f8d7da; color: red; }
        .perlu { background: #fff3cd; color: orange; }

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

        .progress-bar {
            width: 100%;
            height: 20px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
            margin: 5px 0;
        }

        .progress-fill {
            height: 100%;
            display: inline-block;
            text-align: center;
            color: white;
            font-size: 11px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>LAPORAN DISTRIBUSI KONDISI ASET</h1>
    <div class="meta">Tanggal: {{ now()->format('d/m/Y H:i') }}</div>
</div>

<div class="summary">
    <div class="summary-item baik">
        <h3>Kondisi Baik</h3>
        <div class="value">{{ $conditionData['baik'] ?? 0 }}</div>
        <div class="percentage">{{ $totalAsets > 0 ? round((($conditionData['baik'] ?? 0) / $totalAsets) * 100, 1) : 0 }}%</div>
    </div>
    <div class="summary-item perlu">
        <h3>Perlu Perbaikan</h3>
        <div class="value">{{ $conditionData['perlu_perbaikan'] ?? 0 }}</div>
        <div class="percentage">{{ $totalAsets > 0 ? round((($conditionData['perlu_perbaikan'] ?? 0) / $totalAsets) * 100, 1) : 0 }}%</div>
    </div>
    <div class="summary-item rusak">
        <h3>Rusak</h3>
        <div class="value">{{ $conditionData['rusak'] ?? 0 }}</div>
        <div class="percentage">{{ $totalAsets > 0 ? round((($conditionData['rusak'] ?? 0) / $totalAsets) * 100, 1) : 0 }}%</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Kondisi</th>
            <th>Jumlah Aset</th>
            <th>Persentase</th>
            <th>Visualisasi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($conditions as $condition)
        <tr>
            <td><strong>{{ $condition['nama'] }}</strong></td>
            <td>{{ $condition['count'] }}</td>
            <td>{{ round(($condition['count'] / $totalAsets) * 100, 1) }}%</td>
            <td>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ ($condition['count'] / $totalAsets) * 100 }}%; background: 
                        @if(strpos($condition['nama'], 'Baik') !== false) green 
                        @elseif(strpos($condition['nama'], 'Rusak') !== false) red 
                        @else orange 
                        @endif;">
                        {{ ($condition['count'] / $totalAsets) * 100 > 5 ? round(($condition['count'] / $totalAsets) * 100, 0) . '%' : '' }}
                    </div>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <p>Total Aset: <strong>{{ $totalAsets }}</strong></p>
    <p style="margin-top: 20px;">Dihasilkan oleh Sistem Informasi Manajemen Aset</p>
</div>

</body>
</html>
