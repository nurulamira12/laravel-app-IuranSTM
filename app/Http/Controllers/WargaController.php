<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    public function index()
    {
        $rows = Warga::orderBy('warga_id', 'desc')->get();
        return view('warga.index', compact('rows'));
    }

    public function create()
    {
        return view('warga.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'warga_id_number' => 'required|unique:tb_warga,warga_id_number',
            'warga_nama' => 'required',
            'warga_alamat' => 'required',
            'warga_telepon' => 'required',
            'warga_status' => 'required'
        ]);

        Warga::create($request->all());

        return redirect('warga')->with('success', 'Data warga berhasil ditambahkan');
    }

    public function edit($id)
    {
        $row = Warga::findOrFail($id);
        return view('warga.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'warga_id_number' => 'required|unique:tb_warga,warga_id_number,' . $id . ',warga_id',
            'warga_nama' => 'required',
            'warga_alamat' => 'required',
            'warga_telepon' => 'required',
            'warga_status' => 'required'
        ]);

        $warga = Warga::findOrFail($id);
        $warga->update($request->all());

        return redirect('warga')->with('success', 'Data warga berhasil diupdate');
    }

    public function destroy($id)
    {
        $warga = Warga::findOrFail($id);
        $warga->delete();

        return redirect('warga')->with('success', 'Data warga berhasil dihapus');
    }
}