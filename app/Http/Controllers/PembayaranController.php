<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Warga;
use App\Models\JenisIuran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $rows = Pembayaran::with(['warga', 'jenisIuran'])->orderBy('pembayaran_id', 'desc')->get();
        return view('pembayaran.index', compact('rows'));
    }

    public function create()
    {
        $warga = Warga::where('warga_status', 'Aktif')->get();
        $jenisIuran = JenisIuran::all();
        return view('pembayaran.create', compact('warga', 'jenisIuran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pembayaran_tanggal' => 'required|date',
            'warga_id' => 'required',
            'jenis_iuran_id' => 'required',
            'pembayaran_periode' => 'required',
            'pembayaran_nominal' => 'required|numeric',
            'pembayaran_status' => 'required'
        ]);

        Pembayaran::create($request->all());

        return redirect('pembayaran')->with('success', 'Data pembayaran berhasil ditambahkan');
    }

    public function edit($id)
    {
        $row = Pembayaran::findOrFail($id);
        $warga = Warga::where('warga_status', 'Aktif')->get();
        $jenisIuran = JenisIuran::all();
        return view('pembayaran.edit', compact('row', 'warga', 'jenisIuran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pembayaran_tanggal' => 'required|date',
            'warga_id' => 'required',
            'jenis_iuran_id' => 'required',
            'pembayaran_periode' => 'required',
            'pembayaran_nominal' => 'required|numeric',
            'pembayaran_status' => 'required'
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update($request->all());

        return redirect('pembayaran')->with('success', 'Data pembayaran berhasil diupdate');
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();

        return redirect('pembayaran')->with('success', 'Data pembayaran berhasil dihapus');
    }
}