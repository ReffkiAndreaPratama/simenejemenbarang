<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $data = BarangKeluar::with('barang')->get();
        return view('barang_keluar.index', compact('data'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('barang_keluar.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'tanggal_keluar' => 'required',
            'jumlah' => 'required|numeric|min:1'
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        if ($barang->max_stock < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stock tidak mencukupi! Saat ini: ' . $barang->max_stock]);
        }

        BarangKeluar::create($request->all());
        $barang->decrement('max_stock', $request->jumlah);

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Data barang keluar berhasil disimpan. Stock berkurang ' . $request->jumlah . '. Sisa: ' . $barang->fresh()->max_stock);
    }

    public function edit($id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);
        $barang = Barang::all();

        return view('barang_keluar.edit', compact('barangKeluar', 'barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required',
            'tanggal_keluar' => 'required',
            'jumlah' => 'required|numeric'
        ]);

        BarangKeluar::findOrFail($id)->update($request->all());

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Data barang keluar berhasil diubah');
    }

    public function destroy($id)
    {
        BarangKeluar::findOrFail($id)->delete();

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Data barang keluar berhasil dihapus');
    }
}
