<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsetTransfer extends Model
{
    use HasFactory;

    protected $table = 'aset_transfers';

    protected $fillable = [
        'aset_id',
        'from_ruangan_id',
        'to_ruangan_id',
        'transferred_by',
        'keterangan',
        'status'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function aset()
    {
        return $this->belongsTo(Aset::class);
    }

    public function fromRuangan()
    {
        return $this->belongsTo(Ruangan::class, 'from_ruangan_id');
    }

    public function toRuangan()
    {
        return $this->belongsTo(Ruangan::class, 'to_ruangan_id');
    }

    public function transferredBy()
    {
        return $this->belongsTo(User::class, 'transferred_by');
    }
}
