<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class PointsLedger extends Model
{
    use BelongsToTenant;

    protected $table = 'points_ledger';

    protected $fillable = [
        'restaurant_id',
        'customer_id',
        'order_id',
        'type',
        'points',
        'description',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // ── Scopes ──────────────────────────────────
    public function scopeEarnings($query)
    {
        return $query->where('type', 'earn');
    }

    public function scopeRedemptions($query)
    {
        return $query->where('type', 'redeem');
    }

    public function scopeNotExpired($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        });
    }
}
