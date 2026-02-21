<?php

namespace App\Http\Middleware;

use App\Models\Restaurant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the current tenant (restaurant) from the subdomain.
 *
 * Examples:
 *   - granflux.localhost → code = "granflux"
 *   - demo.tudelivery.com → code = "demo"
 *
 * For local development, also accepts ?restaurant=CODE query param.
 */
class ResolveTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $restaurant = $this->resolveRestaurant($request);

        if (!$restaurant) {
            abort(404, 'Restaurante no encontrado.');
        }

        if ($restaurant->isBlocked()) {
            abort(403, 'Este restaurante se encuentra suspendido. Contacte al proveedor.');
        }

        // Bind the resolved tenant to the container for global scope
        app()->instance('current_restaurant', $restaurant);

        // Share with Inertia (available in all React pages)
        if (class_exists(\Inertia\Inertia::class)) {
            \Inertia\Inertia::share('restaurant', [
                'id' => $restaurant->id,
                'name' => $restaurant->name,
                'code' => $restaurant->code,
                'logo_url' => $restaurant->logo_url,
                'primary_color' => $restaurant->primary_color,
                'accepts_delivery' => $restaurant->accepts_delivery,
                'accepts_takeaway' => $restaurant->accepts_takeaway,
            ]);
        }

        return $next($request);
    }

    protected function resolveRestaurant(Request $request): ?Restaurant
    {
        // Priority 1: Query parameter (development only)
        if (app()->environment('local') && $code = $request->query('restaurant')) {
            return Restaurant::where('code', $code)->where('is_active', true)->first();
        }

        // Priority 2: Subdomain
        $host = $request->getHost();
        $parts = explode('.', $host);

        // Skip if host is just 'localhost' or an IP
        if (count($parts) < 2 || $host === 'localhost' || filter_var($host, FILTER_VALIDATE_IP)) {
            // In local dev without subdomain, try the first active restaurant
            if (app()->environment('local')) {
                return Restaurant::where('is_active', true)->first();
            }
            return null;
        }

        $subdomain = $parts[0];

        return Restaurant::where(function ($q) use ($subdomain) {
            $q->where('subdomain', $subdomain)
                ->orWhere('code', $subdomain);
        })->where('is_active', true)->first();
    }
}
