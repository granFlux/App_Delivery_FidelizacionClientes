<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RewardsCatalog extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'rewards_catalog';

    protected $fillable = [
        'restaurant_id',
        'category_id',
        'name',
        'description',
        'image_url',
        'points_required',
        'cash_required',
        'price_update_group',
        'stock_qty',
        'is_active',
    ];

    protected $casts = [
        'cash_required' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
