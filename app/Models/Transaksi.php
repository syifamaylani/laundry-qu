<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Pelanggan;
use App\Models\Paket;
use App\Models\Petugas;
use App\Models\Status;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'pelanggan_id',
        'paket_id',
        'petugas_id',
        'status_id',
        'tgl_masuk',
        'tgl_keluar',
        'berat',
        'total_harga',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }
}