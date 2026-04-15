<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Barang;
use App\Models\Ruangan;
use App\Models\Kondisi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Show report generation page
     */
    public function index()
    {
        $ruangans = Ruangan::all();
        $kondisis = Kondisi::all();

        return view('report.index', [
            'ruangans' => $ruangans,
            'kondisis' => $kondisis,
        ]);
    }

    /**
     * Generate asset report by location
     */
    public function asetByLocation(Request $request)
    {
        $request->validate([
            'ruangan_id' => 'required|exists:ruangan,id'
        ]);

        $ruangan = Ruangan::findOrFail($request->ruangan_id);
        $asets = Aset::where('ruangan_id', $request->ruangan_id)
            ->with(['barang', 'kondisi'])
            ->get();

        $data = [
            'title' => "Laporan Aset - {$ruangan->nama_ruangan}",
            'ruangan' => $ruangan,
            'asets' => $asets,
            'total' => $asets->count(),
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        $pdf = Pdf::loadView('report.aset-by-location', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download("Laporan_Aset_{$ruangan->nama_ruangan}_" . now()->format('Y-m-d') . ".pdf");
    }

    /**
     * Generate condition distribution report
     */
    public function conditionReport(Request $request)
    {
        $asets = Aset::with(['kondisi', 'barang', 'ruangan'])->get();

        $byCondition = $asets->groupBy('kondisi.nama_kondisi')->map(function($group) {
            return $group->count();
        });

        $data = [
            'title' => 'Laporan Distribusi Kondisi Aset',
            'byCondition' => $byCondition,
            'total' => $asets->count(),
            'asets' => $asets,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        $pdf = Pdf::loadView('report.condition-distribution', $data)
            ->setPaper('a4');

        return $pdf->download("Laporan_Kondisi_Aset_" . now()->format('Y-m-d') . ".pdf");
    }

    /**
     * Generate maintenance schedule report
     */
    public function maintenanceReport(Request $request)
    {
        $asets = Aset::with(['barang', 'ruangan'])
            ->whereIn('maintenance_status', ['urgent', 'pending'])
            ->orderBy('next_maintenance')
            ->get();

        $urgent = $asets->where('maintenance_status', 'urgent')->count();
        $pending = $asets->where('maintenance_status', 'pending')->count();

        $data = [
            'title' => 'Laporan Jadwal Maintenance Aset',
            'asets' => $asets,
            'urgent' => $urgent,
            'pending' => $pending,
            'total' => $asets->count(),
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        $pdf = Pdf::loadView('report.maintenance-schedule', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download("Laporan_Maintenance_" . now()->format('Y-m-d') . ".pdf");
    }

    /**
     * Generate inventory valuation report
     */
    public function inventoryValuation()
    {
        $barangs = Barang::with('asets')->get()
            ->map(function($barang) {
                $total_qty = $barang->asets()->sum('jumlah');
                return [
                    'nama' => $barang->nama_barang,
                    'qty' => $total_qty,
                    'kategori' => $barang->kategori->nama_kategori ?? '-'
                ];
            });

        $data = [
            'title' => 'Laporan Valuasi Inventory Barang',
            'barangs' => $barangs,
            'total_items' => $barangs->count(),
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        $pdf = Pdf::loadView('report.inventory-valuation', $data)
            ->setPaper('a4');

        return $pdf->download("Laporan_Valuasi_" . now()->format('Y-m-d') . ".pdf");
    }
}
