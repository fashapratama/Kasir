<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['produk', 'pelanggan'])->latest()->get();
        $produks = Produk::all();
        $pelanggans = Pelanggan::all();

        return view('transaksi.index', compact('transaksis', 'produks', 'pelanggans'));
    }

    public function create()
    {
        $produks = Produk::all();
        $pelanggans = Pelanggan::all();

        return view('transaksi.create', compact('produks', 'pelanggans'));
    }

    public function storeMultiple(Request $request)
    {
        $request->validate([
            'produk_id'    => 'required|array|min:1',
            'produk_id.*'  => 'required|exists:produks,id',
            'jumlah'       => 'required|array|min:1',
            'jumlah.*'     => 'required|integer|min:1',
            'pelanggan_id' => 'nullable|exists:pelanggans,id',
            'tanggal'      => 'required|date',
        ]);

        $produkIds   = $request->produk_id;
        $jumlahs     = $request->jumlah;
        $tanggal     = $request->tanggal;
        $pelangganId = $request->pelanggan_id;

        // Validasi stok
        foreach ($produkIds as $index => $produkId) {
            $produk = Produk::findOrFail($produkId);
            $jumlah = $jumlahs[$index];

            if ($jumlah > $produk->stok) {
                return back()->withErrors([
                    'jumlah' => "Stok tidak cukup untuk produk {$produk->nama}. Tersedia: {$produk->stok}"
                ])->withInput();
            }
        }

        // Simpan transaksi & kurangi stok
        foreach ($produkIds as $index => $produkId) {
            $produk = Produk::findOrFail($produkId);
            $jumlah = $jumlahs[$index];
            $total  = $produk->harga * $jumlah;

            Transaksi::create([
                'produk_id'    => $produk->id,
                'jumlah'       => $jumlah,
                'total'        => $total,
                'tanggal'      => $tanggal,
                'pelanggan_id' => $pelangganId,
                'user_id'      => Auth::id(),
            ]);

            $produk->stok -= $jumlah;
            $produk->save();
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function laporan()
    {
        $laporanPerTanggal = Transaksi::with('produk')
            ->orderBy('tanggal', 'desc')
            ->get()
            ->groupBy('tanggal');

        return view('laporan.index', compact('laporanPerTanggal'));
    }

    public function cetak()
    {
        $laporanPerTanggal = Transaksi::with('produk')
            ->orderBy('tanggal', 'desc')
            ->get()
            ->groupBy('tanggal');

        return view('laporan.cetak', compact('laporanPerTanggal'));
    }
}
