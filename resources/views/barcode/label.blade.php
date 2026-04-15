<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Label Aset</title>
    <style>
        body {
            margin: 10mm;
            font-family: Arial, sans-serif;
            font-size: 11px;
        }
        .label {
            width: 5cm;
            height: 7cm;
            border: 1px solid #ccc;
            padding: 3mm;
            margin: 2mm;
            display: inline-block;
            page-break-inside: avoid;
            vertical-align: top;
            text-align: center;
        }
        .label-content {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .qr-code {
            max-width: 60px;
            max-height: 60px;
            margin-bottom: 3mm;
        }
        .label-text {
            font-weight: bold;
            font-size: 10px;
            word-wrap: break-word;
            line-height: 1.2;
        }
        .label-detail {
            font-size: 8px;
            color: #666;
            margin-top: 2mm;
        }
    </style>
</head>
<body>
    @foreach($aset as $item)
    <div class="label">
        <div class="label-content">
            <div class="qr-code">
                {!! $item->qrcode !!}
            </div>
            <div class="label-text">{{ $item->kode_aset }}</div>
            <div class="label-detail">{{ Str::limit($item->barang->nama_barang, 20) }}</div>
            <div class="label-detail">{{ $item->ruangan->nama_ruangan ?? '-' }}</div>
        </div>
    </div>
    @endforeach
</body>
</html>
