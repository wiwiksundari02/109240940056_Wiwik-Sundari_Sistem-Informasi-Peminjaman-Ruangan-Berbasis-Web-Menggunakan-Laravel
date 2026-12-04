<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [
        'pengunjung_id',
        'input_by',
        'total_harga',
        'tanggal_transaksi',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'total_harga' => 'decimal:2',
    ];

    public function pengunjung(): BelongsTo
    {
        return $this->belongsTo(Pengunjung::class, 'pengunjung_id');
    }

    public function adminInput(): BelongsTo
    {
        return $this->belongsTo(User::class, 'input_by');
    }
}