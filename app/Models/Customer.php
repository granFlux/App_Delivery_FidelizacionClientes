<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    use BelongsToTenant, HasFactory;

    protected $fillable = [
        'restaurant_id',
        'name',
        'email',
        'phone',
        'password',
        'tier',
        'total_points_earned',
        'is_active',
        'default_address',
        'address_extra',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'address_extra' => 'array',
        ];
    }

    // ── Relationships ───────────────────────────
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function pointsLedger()
    {
        return $this->hasMany(PointsLedger::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(Product::class, 'customer_favorites')
            ->withTimestamps();
    }

    // ── Points Helpers ──────────────────────────
    /**
     * Calculate available points from ledger (source of truth).
     */
    public function getAvailablePoints(): int
    {
        return $this->pointsLedger()
            ->where(function ($q) {
                $q->where('type', 'earn')
                    ->where(function ($inner) {
                        $inner->whereNull('expires_at')
                            ->orWhere('expires_at', '>', now());
                    });
            })
            ->orWhere(function ($q) {
                $q->where('customer_id', $this->id)
                    ->whereIn('type', ['redeem', 'expire', 'adjust']);
            })
            ->sum('points');
    }
}
