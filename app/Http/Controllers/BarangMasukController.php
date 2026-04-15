<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $data = BarangMasuk::with('barang')->get();
        return view('barang_masuk.index', compact('data'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('barang_masuk.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'tanggal_masuk' => 'required',
            'jumlah' => 'required|numeric|min:1'
        ]);

        $barangId = $request->barang_id;
        BarangMasuk::create($request->all());
        Barang::where('id', $barangId)->increment('max_stock', $request->jumlah);

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Data barang masuk berhasil disimpan. Stock bertambah ' . $request->jumlah);
    }

    public function edit($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $barang = Barang::all();
        return view('barang_masuk.edit', compact('barangMasuk', 'barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required',
            'tanggal_masuk' => 'required',
            'jumlah' => 'required|numeric'
        ]);

        BarangMasuk::findOrFail($id)->update($request->all());

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Data barang masuk berhasil diubah');
    }

    public function destroy($id)
    {
        BarangMasuk::findOrFail($id)->delete();

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Data barang masuk berhasil dihapus');
    }
}
