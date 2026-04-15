<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'min_stock',
        'max_stock'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function asets()
    {
        return $this->hasMany(Aset::class, 'barang_id');
    }
}
