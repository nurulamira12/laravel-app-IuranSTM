<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\JenisIuran;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $totalWarga = Warga::count();
        $wargaAktif = Warga::where('warga_status', 'Aktif')->count();
        $totalJenisIuran = JenisIuran::count();
        $totalPembayaran = Pembayaran::count();
        $totalPemasukan = Pembayaran::where('pembayaran_status', 'Lunas')->sum('pembayaran_nominal');

        return view('dashboard', compact('totalWarga', 'wargaAktif', 'totalJenisIuran', 'totalPembayaran', 'totalPemasukan'));
    }
}