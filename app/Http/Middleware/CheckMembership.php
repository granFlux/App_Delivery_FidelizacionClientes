<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Check membership status of the current restaurant.
 * Prevents actions when restaurant subscription is expired.
 */
class CheckMembership
{
    public function handle(Request $request, Closure $next): Response
    {
        $restaurant = app('current_restaurant');

        if (!$restaurant) {
            return $next($request);
        }

        if ($restaurant->membership_status === 'blocked') {
            abort(403, 'Restaurante bloqueado. La membresía ha expirado. Contacte al proveedor para reactivar.');
        }

        if ($restaurant->membership_status === 'grace' && $restaurant->grace_until && $restaurant->grace_until->isPast()) {
            // Grace period expired → block
            $restaurant->update(['membership_status' => 'blocked']);
            abort(403, 'Restaurante bloqueado. El período de gracia ha finalizado.');
        }

        return $next($request);
    }
}
