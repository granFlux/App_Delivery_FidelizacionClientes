<?php

namespace App\Models\Traits;

use App\Models\Restaurant;

/**
 * Trait BelongsToTenant
 *
 * Adds multi-tenant scope to any model with restaurant_id.
 * All queries are automatically scoped to the current tenant when resolved.
 */
trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::creating(function ($model) {
            if (!$model->restaurant_id && $tenant = app('current_restaurant')) {
                $model->restaurant_id = $tenant->id;
            }
        });

        // Global scope: auto-filter by restaurant_id when tenant is resolved
        static::addGlobalScope('tenant', function ($builder) {
            if ($tenant = app('current_restaurant')) {
                $builder->where(
                    $builder->getModel()->getTable() . '.restaurant_id',
                    $tenant->id
                );
            }
        });
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}
