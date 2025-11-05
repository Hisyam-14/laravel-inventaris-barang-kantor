<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'barang_id',
        'karyawan_id',
        'jenis_transaksi',
        'jumlah',
        'tanggal',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}
