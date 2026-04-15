<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk'; // ⬅️ INI KUNCINYA

    protected $fillable = [
        'barang_id',
        'tanggal_masuk',
        'jumlah'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
