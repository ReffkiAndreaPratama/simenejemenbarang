<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class StockAlertController extends Controller
{
    /**
     * Show stock alerts
     */
    public function index()
    {
        // Get items below minimum stock
        $lowStockItems = Barang::whereRaw('(SELECT SUM(jumlah) FROM aset WHERE aset.barang_id = barang.id) < min_stock')
            ->with('kategori')
            ->paginate(20);

        // Get items above maximum stock
        $highStockItems = Barang::whereRaw('(SELECT SUM(jumlah) FROM aset WHERE aset.barang_id = barang.id) > max_stock')
            ->with('kategori')
            ->paginate(20);

        // Summary
        $totalBarang = Barang::count();
        $lowStockCount = Barang::whereRaw('(SELECT SUM(jumlah) FROM aset WHERE aset.barang_id = barang.id) < min_stock')->count();
        $highStockCount = Barang::whereRaw('(SELECT SUM(jumlah) FROM aset WHERE aset.barang_id = barang.id) > max_stock')->count();

        return view('stock-alert.index', [
            'lowStockItems' => $lowStockItems,
            'highStockItems' => $highStockItems,
            'lowStockCount' => $lowStockCount,
            'highStockCount' => $highStockCount,
            'totalBarang' => $totalBarang,
        ]);
    }

    /**
     * Get stock summary via API
     */
    public function api()
    {
        $lowStock = Barang::whereRaw('(SELECT SUM(jumlah) FROM aset WHERE aset.barang_id = barang.id) < min_stock')->count();
        $highStock = Barang::whereRaw('(SELECT SUM(jumlah) FROM aset WHERE aset.barang_id = barang.id) > max_stock')->count();

        return response()->json([
            'low_stock' => $lowStock,
            'high_stock' => $highStock,
            'needs_attention' => $lowStock + $highStock
        ]);
    }
}
