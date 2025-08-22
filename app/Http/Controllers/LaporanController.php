<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        // Ambil laporan transaksi per tanggal
        $laporan = DB::table('transaksis')
            ->selectRaw('DATE(tanggal) as tanggal, COUNT(*) as jumlah_transaksi, SUM(total) as total_penjualan')
            ->groupByRaw('DATE(tanggal)')
            ->orderByDesc('tanggal')
            ->get();

        // Hitung total semua penjualan dari seluruh transaksi
        $totalSeluruhPenjualan = DB::table('transaksis')->sum('total');

        return view('laporan.index', compact('laporan', 'totalSeluruhPenjualan'));
    }
}
