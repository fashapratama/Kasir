<?php

// app/Models/Transaksi.php
namespace App\Models;
use Illuminate\Support\Carbon;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = ['produk_id', 'pelanggan_id', 'jumlah', 'total', 'tanggal'];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
}
