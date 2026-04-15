<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Tampilkan laporan aset (halaman)
     */
    public function index()
    {
        return view('laporan.index');
    }

    public function aset()
    {
        $aset = Aset::with(['barang', 'ruangan', 'kondisi'])->get();
        return view('laporan.aset', compact('aset'));
    }

    /**
     * Download laporan aset PDF
     */
    public function cetakAset()
    {
        $aset = Aset::with(['barang', 'ruangan', 'kondisi'])->get();

        $pdf = Pdf::loadView('laporan.aset_pdf', compact('aset'));

        return $pdf->download('laporan_aset_barang.pdf');
    }

    /**
     * Export laporan aset ke CSV
     */
    public function exportAset()
    {
        $aset = Aset::with(['barang', 'ruangan', 'kondisi'])->get();
        
        $filename = 'laporan_aset_'.date('d-m-Y').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $handle = fopen('php://output', 'w');
        
        // Header row
        fputcsv($handle, ['Kode Aset', 'Nama Barang', 'Kategori', 'Ruangan', 'Kondisi', 'Status'], ';');
        
        // Data rows
        foreach ($aset as $item) {
            fputcsv($handle, [
                $item->kode_aset,
                $item->barang->nama_barang ?? '',
                $item->barang->kategori->nama_kategori ?? '',
                $item->ruangan->nama_ruangan ?? '',
                $item->kondisi->nama_kondisi ?? '',
                $item->status,
            ], ';');
        }
        
        fclose($handle);
        exit();
    }

    /**
     * Export laporan barang masuk ke CSV
     */
    public function exportBarangMasuk()
    {
$barangMasuk = BarangMasuk::with(['barang'])->get();
        
        $filename = 'laporan_barang_masuk_'.date('d-m-Y').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $handle = fopen('php://output', 'w');
        
        // Header row
        fputcsv($handle, ['Tanggal', 'Nama Barang', 'Jumlah', 'Keterangan', 'Petugas'], ';');
        
        // Data rows
        foreach ($barangMasuk as $item) {
            fputcsv($handle, [
                $item->tanggal_masuk,
                $item->barang->nama_barang ?? '',
                $item->jumlah,
                $item->keterangan,
                'Admin',
            ], ';');
        }
        
        fclose($handle);
        exit();
    }

    /**
     * Export laporan barang keluar ke CSV
     */
    public function exportBarangKeluar()
    {
$barangKeluar = BarangKeluar::with(['barang'])->get();
        
        $filename = 'laporan_barang_keluar_'.date('d-m-Y').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $handle = fopen('php://output', 'w');
        
        // Header row
        fputcsv($handle, ['Tanggal', 'Nama Barang', 'Jumlah', 'Tujuan', 'Petugas'], ';');
        
        // Data rows
        foreach ($barangKeluar as $item) {
            fputcsv($handle, [
                $item->tanggal_keluar,
                $item->barang->nama_barang ?? '',
                $item->jumlah,
                $item->tujuan,
                'Admin',
            ], ';');
        }
        
        fclose($handle);
        exit();
    }
}
