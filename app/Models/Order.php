<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use BelongsToTenant, HasFactory, SoftDeletes;

    protected $fillable = [
        'restaurant_id',
        'customer_id',
        'order_number',
        'type',
        'delivery_type',
        'subtotal',
        'delivery_fee',
        'discount_amount',
        'total_amount',
        'points_used',
        'points_discount',
        'cash_amount',
        'status',
        'payment_method',
        'payment_status',
        'delivery_address',
        'delivery_address_extra',
        'customer_phone',
        'notes',
        'estimated_time_minutes',
        'driver_name',
        'driver_phone',
        'promotion_id',
        'promotion_snapshot',
        'confirmed_at',
        'preparing_at',
        'ready_at',
        'delivered_at',
        'cancelled_at',
        'cancelled_by',
        'cancel_reason',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'points_discount' => 'decimal:2',
        'cash_amount' => 'decimal:2',
        'delivery_address_extra' => 'array',
        'promotion_snapshot' => 'array',
        'confirmed_at' => 'datetime',
        'preparing_at' => 'datetime',
        'ready_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function transfer()
    {
        return $this->hasOne(Transfer::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function pointsEntries()
    {
        return $this->hasMany(PointsLedger::class);
    }

    // ── Status Helpers ──────────────────────────
    public function isCancellable(): bool
    {
        return $this->status === 'pending';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }
}
