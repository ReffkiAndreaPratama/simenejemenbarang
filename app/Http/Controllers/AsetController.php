<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Barang;
use App\Models\Ruangan;
use App\Models\Kondisi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AsetController extends Controller
{

    public function index()
    {
        $aset = Aset::with(['barang','ruangan','kondisi'])->get();
        return view('aset.index', compact('aset'));
    }


    public function create()
    {
        return view('aset.create', [
            'barang' => Barang::all(),
            'ruangan' => Ruangan::all(),
            'kondisi' => Kondisi::all()
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'ruangan_id' => 'required',
            'kondisi_id' => 'required',
            'tanggal_perolehan' => 'required',
            'jumlah' => 'required|numeric'
        ]);

        $data = $request->all();

        // Upload Foto
        if($request->hasFile('foto')){
            $file = $request->file('foto');
            $namaFile = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('foto_aset'), $namaFile);

            $data['foto'] = $namaFile;
        }

        // Generate kode aset
        $data['kode_aset'] = 'AST-' . strtoupper(Str::random(6));

        Aset::create($data);

        return redirect()->route('aset.index')
            ->with('success','Data aset berhasil disimpan');
    }


    public function edit($id)
    {
        return view('aset.edit', [
            'aset' => Aset::findOrFail($id),
            'barang' => Barang::all(),
            'ruangan' => Ruangan::all(),
            'kondisi' => Kondisi::all()
        ]);
    }


    public function update(Request $request, $id)
    {
        $aset = Aset::findOrFail($id);

        $data = $request->all();

        // Upload Foto Baru
        if($request->hasFile('foto')){
            $file = $request->file('foto');
            $namaFile = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('foto_aset'), $namaFile);

            $data['foto'] = $namaFile;
        }

        $aset->update($data);

        return redirect()->route('aset.index')
            ->with('success','Data aset berhasil diubah');
    }


    public function destroy($id)
    {
        Aset::findOrFail($id)->delete();

        return redirect()->route('aset.index')
            ->with('success','Data aset berhasil dihapus');
    }


    public function detail($id)
    {
        $aset = Aset::with(['barang','ruangan','kondisi'])->findOrFail($id);

        return view('aset.detail', compact('aset'));
    }
    public function cetakQR($id)
    {
        $aset = Aset::with(['barang'])->findOrFail($id);

        return view('aset.cetak_qr', compact('aset'));
    }

}