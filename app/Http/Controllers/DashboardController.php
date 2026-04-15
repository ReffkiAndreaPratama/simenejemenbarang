<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Aset;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get date range from request
        $startDate = request('start_date') ? Carbon::parse(request('start_date')) : Carbon::now()->startOfMonth();
        $endDate = request('end_date') ? Carbon::parse(request('end_date')) : Carbon::now()->endOfMonth();

        // Basic Statistics
        $totalAset = Aset::sum('jumlah');
        $kondisiBaik = Aset::whereHas('kondisi', fn($q) => $q->where('nama_kondisi','Baik'))->sum('jumlah');
        $kondisiRusak = Aset::whereHas('kondisi', fn($q) => $q->where('nama_kondisi','Rusak'))->sum('jumlah');
        $maintenanceCount = Aset::where('status','maintenance')->count();

        // Maintenance Alerts
        $maintenanceUrgent = Aset::where('maintenance_status', 'urgent')->count();
        $maintenancePending = Aset::where('maintenance_status', 'pending')->count();
        $maintenanceTotal = $maintenanceUrgent + $maintenancePending;

        // Recent Activities (Activity Log disabled temporarily)
        $recentActivities = collect(); // Empty collection for now
        
        // Barang Masuk/Keluar by Date Range
        $barangMasukThisMonth = BarangMasuk::whereBetween('tanggal_masuk', [$startDate, $endDate])->sum('jumlah');
        $barangKeluarThisMonth = BarangKeluar::whereBetween('tanggal_keluar', [$startDate, $endDate])->sum('jumlah');

        // Chart Data - Barang Masuk/Keluar by Date 
        $last7Days = [];
        $barangMasukData = [];
        $barangKeluarData = [];

        // Determine date range for chart (7 days or from startDate to endDate)
        $chartDays = $endDate->diffInDays($startDate) > 7 ? 7 : $endDate->diffInDays($startDate) + 1;
        $chartStartDate = $endDate->copy()->subDays($chartDays - 1);

        for ($i = $chartDays - 1; $i >= 0; $i--) {
            $date = $chartStartDate->copy()->addDays($chartDays - 1 - $i);
            $last7Days[] = $date->format('d/m');
            
            $masuk = BarangMasuk::whereDate('tanggal_masuk', $date)->whereBetween('tanggal_masuk', [$startDate, $endDate])->sum('jumlah');
            $keluar = BarangKeluar::whereDate('tanggal_keluar', $date)->whereBetween('tanggal_keluar', [$startDate, $endDate])->sum('jumlah');
            
            $barangMasukData[] = $masuk ?? 0;
            $barangKeluarData[] = $keluar ?? 0;
        }

        // Chart Data - Aset by Kondisi
        $kondisiData = [];
        $kondisiLabels = [];
        $asetByKondisi = Aset::with('kondisi')
            ->get()
            ->groupBy('kondisi.nama_kondisi')
            ->map(fn($items) => $items->sum('jumlah'));

        foreach ($asetByKondisi as $kondisi => $jumlah) {
            $kondisiLabels[] = $kondisi ?? 'Unknown';
            $kondisiData[] = $jumlah;
        }

        // Chart Data - Aset by Ruangan
        $ruanganData = [];
        $ruanganLabels = [];
        $asetByRuangan = Aset::with('ruangan')
            ->get()
            ->groupBy('ruangan.nama_ruangan')
            ->map(fn($items) => $items->sum('jumlah'));

        foreach ($asetByRuangan as $ruangan => $jumlah) {
            $ruanganLabels[] = $ruangan ?? 'Unknown';
            $ruanganData[] = $jumlah;
        }

        return view('dashboard', [
            // Basic Stats
            'totalAset' => $totalAset,
            'kondisiBaik' => $kondisiBaik,
            'kondisiRusak' => $kondisiRusak,
            'maintenance' => $maintenanceCount,
            
            // Maintenance
            'maintenanceUrgent' => $maintenanceUrgent,
            'maintenancePending' => $maintenancePending,
            'maintenanceTotal' => $maintenanceTotal,
            
            // Monthly Data
            'barangMasukThisMonth' => $barangMasukThisMonth,
            'barangKeluarThisMonth' => $barangKeluarThisMonth,
            
            // Chart Data
            'last7Days' => json_encode($last7Days),
            'barangMasukData' => json_encode($barangMasukData),
            'barangKeluarData' => json_encode($barangKeluarData),
            'kondisiLabels' => json_encode($kondisiLabels),
            'kondisiData' => json_encode($kondisiData),
            'ruanganLabels' => json_encode($ruanganLabels),
            'ruanganData' => json_encode($ruanganData),
            
            // Recent Data
            'recent' => Aset::latest()->take(5)->get(),
            'recentActivities' => $recentActivities,
            
            // Role
            'userRole' => auth()->user()->role,
            
            // Date Range
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
        ]);
    }
}


