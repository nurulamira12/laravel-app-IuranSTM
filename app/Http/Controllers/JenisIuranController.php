<?php

namespace App\Http\Controllers;

use App\Models\JenisIuran;
use Illuminate\Http\Request;

class JenisIuranController extends Controller
{
    public function index()
    {
        $rows = JenisIuran::orderBy('jenis_iuran_id', 'desc')->get();
        return view('jenis_iuran.index', compact('rows'));
    }

    public function create()
    {
        return view('jenis_iuran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_iuran_nama' => 'required',
            'jenis_iuran_nominal' => 'required|numeric',
            'jenis_iuran_deskripsi' => 'nullable'
        ]);

        JenisIuran::create($request->all());

        return redirect('jenis-iuran')->with('success', 'Data jenis iuran berhasil ditambahkan');
    }

    public function edit($id)
    {
        $row = JenisIuran::findOrFail($id);
        return view('jenis_iuran.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_iuran_nama' => 'required',
            'jenis_iuran_nominal' => 'required|numeric',
            'jenis_iuran_deskripsi' => 'nullable'
        ]);

        $jenisIuran = JenisIuran::findOrFail($id);
        $jenisIuran->update($request->all());

        return redirect('jenis-iuran')->with('success', 'Data jenis iuran berhasil diupdate');
    }

    public function destroy($id)
    {
        $jenisIuran = JenisIuran::findOrFail($id);
        $jenisIuran->delete();

        return redirect('jenis-iuran')->with('success', 'Data jenis iuran berhasil dihapus');
    }
}