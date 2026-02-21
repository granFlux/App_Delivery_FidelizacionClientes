<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'restaurant_id',
        'order_id',
        'mp_payment_id',
        'mp_preference_id',
        'mp_external_reference',
        'status',
        'amount',
        'net_amount',
        'currency',
        'payment_method_type',
        'raw_webhook_payload',
        'idempotency_key',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'raw_webhook_payload' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
