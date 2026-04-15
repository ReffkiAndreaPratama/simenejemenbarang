<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    /**
     * Generate QR code untuk aset
     */
    public function generate($id)
    {
        $aset = Aset::findOrFail($id);
        
        // Generate QR code yang pointing ke halaman detail aset
        $qrCode = QrCode::size(300)
            ->format('svg')
            ->generate(route('aset.detail', $aset->id));

        return response($qrCode, 200)
            ->header('Content-Type', 'image/svg+xml');
    }

    /**
     * Download QR code sebagai SVG
     */
    public function download($id)
    {
        $aset = Aset::findOrFail($id);
        
        $qrCode = QrCode::size(300)
            ->format('svg')
            ->generate(route('aset.detail', $aset->id));

        return response($qrCode, 200)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="qrcode_'.$aset->kode_aset.'.svg"');
    }

    /**
     * Tampilkan halaman scanner QR code
     */
    public function scanner()
    {
        return view('qrcode.scanner');
    }

    /**
     * Process scan result untuk find aset
     */
    public function scan($id)
    {
        $aset = Aset::with(['barang', 'ruangan', 'kondisi'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $aset->id,
                'kode_aset' => $aset->kode_aset,
                'barang' => $aset->barang->nama_barang ?? '-',
                'ruangan' => $aset->ruangan->nama_ruangan ?? '-',
                'kondisi' => $aset->kondisi->nama_kondisi ?? '-',
                'jumlah' => $aset->jumlah,
                'status' => $aset->status,
                'url' => route('aset.detail', $aset->id)
            ]
        ]);
    }
}
