<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'room',
        'date',
        'start_time',
        'participants',
        'guest_list',
        'purpose',
        'service_tier',
        'extras',
        'tier_fee',
        'extras_total',
        'total_cost',
        'user_id',
        'user_name',
        'registered_for_user_id',
        'registered_by',
        'registered_by_id',
        'status',
        'closed_at',
        'finished_at',
        'closed_by',
    ];

    protected $casts = [
        'date' => 'date',
        'guest_list' => 'array',
        'extras' => 'array',
        'participants' => 'integer',
        'tier_fee' => 'integer',
        'extras_total' => 'integer',
        'total_cost' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function registeredForUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_for_user_id');
    }

    public function registeredByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by_id');
    }
}