<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashTransaction extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'tanggal',
        'jenis',
        'kategori_id',
        'deskripsi',
        'jumlah',
        'user_id'
    ];
}
