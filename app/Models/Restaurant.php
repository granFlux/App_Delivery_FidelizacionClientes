<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Restaurant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'subdomain',
        'name',
        'restaurant_type',
        'logo_url',
        'cover_url',
        'primary_color',
        'secondary_color',
        'description',
        'phone',
        'email',
        'address',
        'latitude',
        'longitude',
        'schedule',
        'accepts_delivery',
        'accepts_takeaway',
        'points_per_currency',
        'points_expiry_years',
        'tier_rules',
        'membership_status',
        'membership_expiry',
        'grace_until',
        'mp_access_token',
        'mp_public_key',
        'mp_webhook_secret',
        'is_active',
    ];

    protected $casts = [
        'schedule' => 'array',
        'tier_rules' => 'array',
        'accepts_delivery' => 'boolean',
        'accepts_takeaway' => 'boolean',
        'is_active' => 'boolean',
        'membership_expiry' => 'date',
        'grace_until' => 'date',
    ];

    protected $hidden = [
        'mp_access_token',
        'mp_public_key',
        'mp_webhook_secret',
    ];

    // ── Relationships ───────────────────────────
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function promotions()
    {
        return $this->hasMany(Promotion::class);
    }

    // ── Helpers ──────────────────────────────────
    public function isBlocked(): bool
    {
        return $this->membership_status === 'blocked';
    }

    public function isInGrace(): bool
    {
        return $this->membership_status === 'grace'
            && $this->grace_until
            && $this->grace_until->isFuture();
    }
}
