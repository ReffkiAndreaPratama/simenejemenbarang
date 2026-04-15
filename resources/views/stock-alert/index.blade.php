@extends('layouts.app')

@section('title', 'Stock Alerts')

@section('content')

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Stock Level Alerts</h2>
            <p class="text-muted">Pantau stok barang yang perlu perhatian</p>
        </div>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">TOTAL BARANG</small>
                <h3 class="fw-bold">{{ $totalBarang }}</h3>
                <small class="text-secondary">Semua item</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 border-left border-danger">
                <small class="text-muted">STOK RENDAH</small>
                <h3 class="fw-bold text-danger">{{ $lowStockCount }}</h3>
                <small class="text-danger">Di bawah minimum</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 border-left border-warning">
                <small class="text-muted">STOK TINGGI</small>
                <h3 class="fw-bold text-warning">{{ $highStockCount }}</h3>
                <small class="text-warning">Di atas maximum</small>
            </div>
        </div>
    </div>

    <!-- LOW STOCK ITEMS -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">
                <i class="fas fa-exclamation-circle"></i> Stok Rendah ({{ $lowStockCount }})
            </h5>
        </div>

        <div class="card-body">
            @if($lowStockItems->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="20%">Nama Barang</th>
                                <th width="15%">Kategori</th>
                                <th width="12%">Min Stock</th>
                                <th width="12%">Stok Saat Ini</th>
                                <th width="15%">Status</th>
                                <th width="26%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockItems as $item)
                                @php
                                    $currentStock = $item->asets()->sum('jumlah');
                                    $deficit = $item->min_stock - $currentStock;
                                @endphp
                                <tr>
                                    <td><strong>{{ $item->nama_barang }}</strong></td>
                                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                    <td>{{ $item->min_stock }}</td>
                                    <td>
                                        <span class="badge bg-danger">{{ $currentStock }}</span>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-danger" 
                                                style="width: {{ ($currentStock / $item->min_stock) * 100 }}%">
                                                {{ number_format(($currentStock / $item->min_stock) * 100, 0) }}%
                                            </div>
                                        </div>
                                        <small class="text-danger">Kurang: {{ $deficit }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Atur Min/Max
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $lowStockItems->links() }}
            @else
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Semua stok barang normal
                </div>
            @endif
        </div>
    </div>

    <!-- HIGH STOCK ITEMS -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">
                <i class="fas fa-info-circle"></i> Stok Tinggi ({{ $highStockCount }})
            </h5>
        </div>

        <div class="card-body">
            @if($highStockItems->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="20%">Nama Barang</th>
                                <th width="15%">Kategori</th>
                                <th width="12%">Max Stock</th>
                                <th width="12%">Stok Saat Ini</th>
                                <th width="15%">Status</th>
                                <th width="26%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($highStockItems as $item)
                                @php
                                    $currentStock = $item->asets()->sum('jumlah');
                                    $excess = $currentStock - $item->max_stock;
                                @endphp
                                <tr>
                                    <td><strong>{{ $item->nama_barang }}</strong></td>
                                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                    <td>{{ $item->max_stock }}</td>
                                    <td>
                                        <span class="badge bg-warning text-dark">{{ $currentStock }}</span>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-warning" 
                                                style="width: 100%">
                                                Excess: {{ $excess }}
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Atur Min/Max
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $highStockItems->links() }}
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Tidak ada stok yang berlebih
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
