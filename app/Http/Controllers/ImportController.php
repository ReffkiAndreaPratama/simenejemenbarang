<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Barang;
use App\Models\Ruangan;
use App\Models\Kondisi;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    /**
     * Show import page
     */
    public function create()
    {
        return view('import.aset-import');
    }

    /**
     * Handle import file
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv'
        ], [
            'file.required' => 'File harus dipilih',
            'file.mimes' => 'File harus berformat Excel atau CSV'
        ]);

        try {
            $file = $request->file('file');
            $data = [];
            $errors = [];
            $count = 0;

            // Read file
            if ($file->getClientOriginalExtension() === 'csv') {
                $data = $this->readCSV($file);
            } else {
                $data = Excel::toArray([], $file)[0];
            }

            // Validate and insert
            foreach ($data as $index => $row) {
                if ($index === 0) continue; // Skip header

                $result = $this->validateAndCreateAset($row, $index + 1);
                if ($result['success']) {
                    $count++;
                } else {
                    $errors[] = $result['error'];
                }
            }

            return back()->with([
                'success' => true,
                'message' => "Berhasil import $count data aset. " . (count($errors) > 0 ? 'Error: ' . implode(', ', $errors) : ''),
                'imported' => $count,
                'failed' => count($errors)
            ]);

        } catch (\Exception $e) {
            return back()->with([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Read CSV file
     */
    private function readCSV($file)
    {
        $data = [];
        $handle = fopen($file->getRealPath(), 'r');

        while (($line = fgetcsv($handle)) !== false) {
            $data[] = $line;
        }

        fclose($handle);
        return $data;
    }

    /**
     * Validate and create aset from row
     */
    private function validateAndCreateAset($row, $lineNumber)
    {
        try {
            // Validate required fields
            if (empty($row[0]) || empty($row[1]) || empty($row[2])) {
                return [
                    'success' => false,
                    'error' => "Baris $lineNumber: Kode/Nama Aset/Barang wajib diisi"
                ];
            }

            // Find or verify barang
            $barang = Barang::where('nama_barang', trim($row[1]))->first();
            if (!$barang) {
                return [
                    'success' => false,
                    'error' => "Baris $lineNumber: Barang '{$row[1]}' tidak ditemukan"
                ];
            }

            // Find ruangan
            $ruangan = Ruangan::where('nama_ruangan', trim($row[2]))->first();
            if (!$ruangan) {
                return [
                    'success' => false,
                    'error' => "Baris $lineNumber: Ruangan '{$row[2]}' tidak ditemukan"
                ];
            }

            // Find kondisi (default to 'Baik')
            $kondisi = Kondisi::where('nama_kondisi', trim($row[3] ?? 'Baik'))->first();
            if (!$kondisi) {
                $kondisi = Kondisi::where('nama_kondisi', 'Baik')->first();
            }

            // Create aset
            Aset::create([
                'kode_aset' => trim($row[0]),
                'barang_id' => $barang->id,
                'ruangan_id' => $ruangan->id,
                'kondisi_id' => $kondisi->id,
                'status' => trim($row[4] ?? 'aktif'),
                'jumlah' => intval($row[5] ?? 1),
            ]);

            return ['success' => true];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => "Baris $lineNumber: " . $e->getMessage()
            ];
        }
    }

    /**
     * Download template
     */
    public function template()
    {
        $file = storage_path('app/templates/aset_import_template.csv');

        if (!file_exists($file)) {
            $template = "Kode Aset,Nama Barang,Ruangan,Kondisi,Status,Jumlah\n";
            $template .= "AS-001,Laptop Dell,Ruang Koordinator,Baik,aktif,1\n";
            $template .= "AS-002,Monitor LG,Ruang Koordinator,Baik,aktif,1\n";
            $template .= "AS-003,Keyboard,Ruang Admin,Baik,aktif,5\n";

            @mkdir(storage_path('app/templates'), 0755, true);
            file_put_contents($file, $template);
        }

        return response()->download($file, 'aset_import_template.csv');
    }
}
