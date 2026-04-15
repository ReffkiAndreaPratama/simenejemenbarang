<?php

namespace App\Http\Controllers;

use App\Models\Kondisi;
use Illuminate\Http\Request;

class KondisiController extends Controller
{
    public function index()
    {
        $kondisi = Kondisi::all();
        return view('kondisi.index', compact('kondisi'));
    }

    public function create()
    {
        return view('kondisi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kondisi' => 'required'
        ]);

        Kondisi::create($request->all());

        return redirect()->route('kondisi.index')
            ->with('success', 'Data kondisi berhasil disimpan');
    }

    public function edit($id)
    {
        $kondisi = Kondisi::findOrFail($id);
        return view('kondisi.edit', compact('kondisi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kondisi' => 'required'
        ]);

        $kondisi = Kondisi::findOrFail($id);
        $kondisi->update($request->all());

        return redirect()->route('kondisi.index')
            ->with('success', 'Data kondisi berhasil diubah');
    }

    public function destroy($id)
    {
        Kondisi::findOrFail($id)->delete();

        return redirect()->route('kondisi.index')
            ->with('success', 'Data kondisi berhasil dihapus');
    }
}
