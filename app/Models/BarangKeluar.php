<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $table = 'barang_keluar'; // ⬅️ WAJIB ADA

    protected $fillable = [
        'barang_id',
        'tanggal_keluar',
        'jumlah'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
