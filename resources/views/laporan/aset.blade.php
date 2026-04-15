<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Aset</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h3 {
            margin: 0;
        }

        .header h4 {
            margin: 5px 0 0 0;
            font-weight: normal;
        }

        .info {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 11px;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        td {
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 40px;
            width: 100%;
        }

        .signature {
            width: 250px;
            float: right;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <h3>LAPORAN DATA ASET BARANG KANTOR</h3>
        <h4>RBTV Bengkulu</h4>
    </div>

    <div class="info">
        Tanggal Cetak: {{ date('d-m-Y') }}
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Nama Barang</th>
                <th>Ruangan</th>
                <th>Kondisi</th>
                <th>Tanggal Perolehan</th>
                <th width="60">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp

            @foreach($aset as $a)
                @php $total += $a->jumlah; @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $a->barang->nama_barang }}</td>
                    <td>{{ $a->ruangan->nama_ruangan }}</td>
                    <td class="text-center">{{ $a->kondisi->nama_kondisi }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($a->tanggal_perolehan)->format('d-m-Y') }}
                    </td>
                    <td class="text-center">{{ $a->jumlah }}</td>
                </tr>
            @endforeach

            <!-- TOTAL -->
            <tr>
                <td colspan="5" class="text-right"><strong>Total Aset</strong></td>
                <td class="text-center"><strong>{{ $total }}</strong></td>
            </tr>

        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <div class="signature">
            Bengkulu, {{ date('d-m-Y') }}<br><br>
            Petugas Inventaris<br><br><br>
            ______________________
        </div>
    </div>

</body>
</html>
