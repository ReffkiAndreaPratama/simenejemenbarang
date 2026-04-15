<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Valuasi Inventori</title>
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

        .summary-box {
            background: #2c3e50;
            color: white;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
            text-align: center;
        }

        .summary-box h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
        }

        .summary-box .value {
            font-size: 24px;
            font-weight: bold;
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

        .category-header {
            background: #ecf0f1;
            font-weight: bold;
            font-size: 13px;
        }

        .numeric {
            text-align: right;
        }

        .footer {
            margin-top: 30px;
            font-size: 11px;
            color: #666;
            text-align: right;
        }

        .warning {
            background: #fff3cd;
            padding: 10px;
            border-left: 4px solid orange;
            margin: 10px 0;
            font-size: 12px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>LAPORAN VALUASI INVENTORI</h1>
    <div class="meta">Status Stok: Per {{ now()->format('d/m/Y') }}</div>
    <div class="meta">Tanggal Laporan: {{ now()->format('d/m/Y H:i') }}</div>
</div>

<div class="summary-box">
    <h3>Total Item dalam Sistem</h3>
    <div class="value">{{ $totalItems }}</div>
</div>

@if($lowStockCount > 0)
<div class="warning">
    ⚠️ <strong>{{ $lowStockCount }} Kategori</strong> memiliki stok di bawah minimum yang ditentukan
</div>
@endif

<table>
    <thead>
        <tr>
            <th>Kategori</th>
            <th class="numeric">Stok Saat Ini</th>
            <th class="numeric">Stok Minimum</th>
            <th class="numeric">Stok Maksimum</th>
            <th class="numeric">Status</th>
            <th class="numeric">Persentase Kapasitas</th>
        </tr>
    </thead>
    <tbody>
        @forelse($categories as $category)
        <tr class="{{ $category['stock'] < $category['min_stock'] ? 'warning' : '' }}">
            <td><strong>{{ $category['name'] }}</strong></td>
            <td class="numeric">{{ $category['stock'] }}</td>
            <td class="numeric">{{ $category['min_stock'] }}</td>
            <td class="numeric">{{ $category['max_stock'] }}</td>
            <td class="numeric">
                @if($category['stock'] < $category['min_stock'])
                    <span style="color: red; font-weight: bold;">Rendah ⚠️</span>
                @elseif($category['stock'] > $category['max_stock'])
                    <span style="color: orange;">Tinggi</span>
                @else
                    <span style="color: green;">Optimal ✓</span>
                @endif
            </td>
            <td class="numeric">
                {{ $category['max_stock'] > 0 ? round(($category['stock'] / $category['max_stock']) * 100, 1) : 0 }}%
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align: center; color: #999;">Tidak ada data kategori</td>
        </tr>
        @endforelse
    </tbody>
</table>

<table style="margin-top: 30px;">
    <thead>
        <tr>
            <th>Item / Barang</th>
            <th class="numeric">Kuantitas</th>
            <th class="numeric">Kategori</th>
            <th class="numeric">Status Stok</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $item)
        <tr>
            <td>{{ $item['name'] }}</td>
            <td class="numeric">{{ $item['stock'] }}</td>
            <td>{{ $item['category'] }}</td>
            <td class="numeric">
                @if($item['stock'] < $item['min_stock'])
                    <span style="color: red;">Rendah</span>
                @elseif($item['stock'] > $item['max_stock'])
                    <span style="color: orange;">Berlebih</span>
                @else
                    <span style="color: green;">Optimal</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" style="text-align: center; color: #999;">Tidak ada data barang</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    <p>Total Kategori: <strong>{{ count($categories) }}</strong> | Total Barang: <strong>{{ count($items) }}</strong></p>
    <p>Item dengan Stok Rendah: <strong>{{ $lowStockCount }}</strong></p>
    <p style="margin-top: 20px;">Dihasilkan oleh Sistem Informasi Manajemen Aset</p>
</div>

</body>
</html>
