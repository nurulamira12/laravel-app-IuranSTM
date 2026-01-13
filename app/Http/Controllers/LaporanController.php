<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::with(['warga', 'jenisIuran']);

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('pembayaran_tanggal', [$request->tanggal_mulai, $request->tanggal_akhir]);
        }

        if ($request->filled('status')) {
            $query->where('pembayaran_status', $request->status);
        }

        $rows = $query->orderBy('pembayaran_tanggal', 'desc')->get();
        $totalPemasukan = $query->where('pembayaran_status', 'Lunas')->sum('pembayaran_nominal');

        return view('laporan.index', compact('rows', 'totalPemasukan'));
    }
}