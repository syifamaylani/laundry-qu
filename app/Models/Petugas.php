<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    use HasFactory;

    protected $table = 'petugas';

   protected $fillable = [
    'nama',
    'username',
    'password',
    'level',
];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}