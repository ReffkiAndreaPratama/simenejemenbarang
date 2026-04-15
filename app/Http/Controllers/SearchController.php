<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Ruangan;
use App\Models\Kondisi;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Show advanced search page
     */
    public function index()
    {
        // Get filter options
        $kategoris = Kategori::all();
        $ruangans = Ruangan::all();
        $kondisis = Kondisi::all();

        // Get search results if query exists
        $asets = collect();
        $searched = false;

        if (request()->has('search') || request()->has('kategori_id') || request()->has('ruangan_id') || request()->has('kondisi_id')) {
            $searched = true;
            $query = Aset::with(['barang', 'ruangan', 'kondisi']);

            // Search keyword
            if (request()->filled('search')) {
                $search = request('search');
                $query->where(function ($q) use ($search) {
                    $q->where('kode_aset', 'like', "%$search%")
                        ->orWhereHas('barang', fn($q2) => $q2->where('nama_barang', 'like', "%$search%"))
                        ->orWhereHas('ruangan', fn($q2) => $q2->where('nama_ruangan', 'like', "%$search%"));
                });
            }

            // Filter kategori
            if (request()->filled('kategori_id')) {
                $query->whereHas('barang', fn($q) => $q->where('kategori_id', request('kategori_id')));
            }

            // Filter ruangan
            if (request()->filled('ruangan_id')) {
                $query->where('ruangan_id', request('ruangan_id'));
            }

            // Filter kondisi
            if (request()->filled('kondisi_id')) {
                $query->where('kondisi_id', request('kondisi_id'));
            }

            // Filter status
            if (request()->filled('status')) {
                $query->where('status', request('status'));
            }

            // Filter maintenance status
            if (request()->filled('maintenance_status')) {
                $query->where('maintenance_status', request('maintenance_status'));
            }

            $asets = $query->paginate(20);
        }

        return view('search.advanced-search', [
            'kategoris' => $kategoris,
            'ruangans' => $ruangans,
            'kondisis' => $kondisis,
            'asets' => $asets,
            'searched' => $searched,
            'totalResults' => $searched ? $asets->total() : 0,
        ]);
    }

    /**
     * API endpoint for quick search
     */
    public function api(Request $request)
    {
        $q = request('q', '');

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $results = Aset::with(['barang', 'ruangan', 'kondisi'])
            ->where('kode_aset', 'like', "%$q%")
            ->orWhereHas('barang', fn($query) => $query->where('nama_barang', 'like', "%$q%"))
            ->limit(10)
            ->get()
            ->map(fn($aset) => [
                'id' => $aset->id,
                'text' => "{$aset->kode_aset} - {$aset->barang->nama_barang}",
                'barang' => $aset->barang->nama_barang,
                'ruangan' => $aset->ruangan->nama_ruangan,
                'kondisi' => $aset->kondisi->nama_kondisi,
            ]);

        return response()->json($results);
    }
}
