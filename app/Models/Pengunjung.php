<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengunjung extends Model
{
    protected $table = 'pengunjung';

    protected $fillable = [
        'nama',
        'no_hp',
        'alamat',
        'created_by',
    ];

    // Admin yang mendaftarkan pengunjung ini
    public function pendaftar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Daftar transaksi penjualan milik pengunjung ini
    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'pengunjung_id');
    }
}