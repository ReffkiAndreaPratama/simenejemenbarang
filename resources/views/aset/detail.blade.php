@extends('layouts.app')

@section('title','Detail Aset')

@section('content')

<div class="container-fluid">

<h4 class="mb-4">Detail Aset</h4>

<div class="card shadow-sm border-0">
<div class="card-body">

<div class="row">

<div class="col-md-6">

<p><b>Kode Aset :</b> {{ $aset->kode_aset }}</p>
<p><b>Barang :</b> {{ $aset->barang->nama_barang }}</p>
<p><b>Ruangan :</b> {{ $aset->ruangan->nama_ruangan }}</p>
<p><b>Kondisi :</b> {{ $aset->kondisi->nama_kondisi }}</p>
<p><b>Jumlah :</b> {{ $aset->jumlah }}</p>

</div>


<div class="col-md-6 text-center">

@if($aset->foto)
<img src="{{ asset('foto_aset/'.$aset->foto) }}"
     class="img-thumbnail mb-3"
     width="200">
@endif

<h6 class="mt-2">QR Code Aset</h6>

{!! QrCode::size(180)->generate(route('aset.detail',$aset->id)) !!}

</div>

</div>

</div>
</div>

<a href="{{ route('aset.index') }}" class="btn btn-secondary mt-3">
Kembali
</a>

</div>

@endsection