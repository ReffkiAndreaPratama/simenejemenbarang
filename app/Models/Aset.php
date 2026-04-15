<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    use HasFactory;

    protected $table = 'aset';

    protected $fillable = [
        'barang_id',
        'ruangan_id',
        'kondisi_id',
        'tanggal_perolehan',
        'jumlah',
        'status',
        'kode_aset',
        'foto',
        'last_maintenance',
        'next_maintenance',
        'maintenance_status',
        'maintenance_notes'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function kondisi()
    {
        return $this->belongsTo(Kondisi::class);
    }
}
