<!DOCTYPE html>
<html>
<head>
<title>Cetak QR Aset</title>
<style>
body{
text-align:center;
font-family:Arial;
}

.qr-box{
border:1px solid #000;
display:inline-block;
padding:20px;
margin-top:40px;
}
</style>
</head>

<body onload="window.print()">

<div class="qr-box">

<h4>{{ $aset->barang->nama_barang }}</h4>

{!! QrCode::size(200)->generate(route('aset.detail',$aset->id)) !!}

<p>{{ $aset->kode_aset }}</p>

</div>

</body>
</html>