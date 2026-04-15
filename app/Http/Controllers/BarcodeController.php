<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class BarcodeController extends Controller
{
    /**
     * Tampilkan halaman generate barcode/label
     */
    public function index()
    {
        $aset = Aset::with(['barang', 'ruangan', 'kondisi'])->get();
        return view('barcode.index', compact('aset'));
    }

    /**
     * Generate preview barcode untuk satu aset
     */
    public function preview($id)
    {
        $aset = Aset::with(['barang', 'ruangan', 'kondisi'])->findOrFail($id);
        
        $qrCode = QrCode::format('svg')->size(150)->generate(route('aset.detail', $aset->id));
        
        return view('barcode.preview', compact('aset', 'qrCode'));
    }

    /**
     * Generate PDF dengan label untuk print
     */
    public function generatePdf(array $ids = [])
    {
        // Jika tidak ada ID, default semua
        if (empty($ids) && request('ids')) {
            $ids = json_decode(request('ids'), true);
        }

        if (empty($ids)) {
            $aset = Aset::with(['barang', 'ruangan', 'kondisi'])->get();
        } else {
            $aset = Aset::with(['barang', 'ruangan', 'kondisi'])->whereIn('id', $ids)->get();
        }

        // Generate QR codes for each aset
        $aset->each(function ($asset) {
            $asset->qrcode = QrCode::format('svg')->size(120)->generate(route('aset.detail', $asset->id));
        });

        $pdf = Pdf::loadView('barcode.label', compact('aset'));
        $pdf->setPaper('A4');
        
        return $pdf->download('labels_aset_'.date('Y-m-d_His').'.pdf');
    }

    /**
     * Download barcode sebagai ZIP
     */
    public function downloadZip(array $ids = [])
    {
        if (empty($ids) && request('ids')) {
            $ids = json_decode(request('ids'), true);
        }

        if (empty($ids)) {
            $aset = Aset::get();
        } else {
            $aset = Aset::whereIn('id', $ids)->get();
        }

        $zip = new \ZipArchive();
        $zipFileName = 'barcodes_'.date('Y-m-d_His').'.zip';
        $zipPath = storage_path('app/temp/'.$zipFileName);

        // Create temp directory
        if (!is_dir(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        if ($zip->open($zipPath, \ZipArchive::CREATE) === true) {
            foreach ($aset as $asset) {
                $qrCode = QrCode::format('png')->size(300)->generate(route('aset.detail', $asset->id));
                $fileName = 'QR_'.$asset->kode_aset.'.png';
                $zip->addFromString($fileName, $qrCode);
            }
            $zip->close();

            return response()->download($zipPath)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Gagal membuat ZIP file');
    }

    /**
     * Generate label template dengan berbagai ukuran
     */
    public function labelTemplate()
    {
        $templates = [
            'small' => ['width' => '4cm', 'height' => '5cm', 'perPage' => 24],
            'medium' => ['width' => '5cm', 'height' => '7cm', 'perPage' => 12],
            'large' => ['width' => '8cm', 'height' => '10cm', 'perPage' => 6],
        ];

        return view('barcode.template', compact('templates'));
    }

    /**
     * Generate custom label PDF
     */
    public function generateCustomLabel($template = 'medium')
    {
        $aset = Aset::with(['barang', 'ruangan', 'kondisi'])->get();

        // Generate QR codes
        $aset->each(function ($asset) {
            $asset->qrcode = QrCode::format('svg')->size(100)->generate(route('aset.detail', $asset->id));
        });

        $templates = [
            'small' => ['width' => '4', 'height' => '5', 'perPage' => 24],
            'medium' => ['width' => '5', 'height' => '7', 'perPage' => 12],
            'large' => ['width' => '8', 'height' => '10', 'perPage' => 6],
        ];

        $config = $templates[$template] ?? $templates['medium'];

        $pdf = Pdf::loadView('barcode.custom-label', compact('aset', 'config'));
        $pdf->setPaper([0, 0, 283.46, 354.33]); // A4 size

        return $pdf->download('label_'.date('Y-m-d').'_'.$template.'.pdf');
    }

    /**
     * Export label data as CSV
     */
    public function exportCsv()
    {
        $aset = Aset::with(['barang', 'ruangan', 'kondisi'])->get();

        $csv = "Kode Aset,Barang,Kategori,Ruangan,Kondisi,Jumlah,Status\n";
        
        foreach ($aset as $item) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s",%d,"%s"'."\n",
                $item->kode_aset,
                $item->barang->nama_barang ?? '-',
                $item->barang->kategori->nama_kategori ?? '-',
                $item->ruangan->nama_ruangan ?? '-',
                $item->kondisi->nama_kondisi ?? '-',
                $item->jumlah,
                $item->status
            );
        }

        return response($csv, 200)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="barcode_data_'.date('Y-m-d').'.csv"');
    }
}
