<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Paket;
use App\Models\Petugas;
use App\Models\Status;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        // TOTAL DATA LAUNDRY
        $totalPelanggan = Pelanggan::count();
        $totalPaket     = Paket::count();
        $totalPetugas   = Petugas::count();
        $totalStatus    = Status::count();
        $totalTransaksi = Transaksi::count();

        // DATA TRANSAKSI TERBARU (tabel dashboard)
        $transaksi = Transaksi::latest()->take(5)->get();

        // GRAFIK BULANAN TRANSAKSI
        $monthlyTransaksi = Transaksi::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        // GRAFIK PAKET (opsional kalau mau)
        $monthlyPaket = Paket::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        return view('admin.dashboard', compact(
            'totalPelanggan',
            'totalPaket',
            'totalPetugas',
            'totalStatus',
            'totalTransaksi',
            'transaksi',
            'monthlyTransaksi',
            'monthlyPaket'
        ));
    }
}