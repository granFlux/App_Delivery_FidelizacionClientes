<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $restaurant = app('current_restaurant');
        $search = $request->query('search');
        $categorySlug = $request->query('category');

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'emoji', 'image_url']);

        // Build products query (all active products, filterable)
        $productsQuery = Product::where('is_active', true)
            ->with('category:id,name,slug');

        if ($categorySlug) {
            $productsQuery->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($search) {
            $productsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $productsQuery->orderBy('sort_order')->get();

        // Group products by category for the view
        $productsByCategory = $products->groupBy(fn($p) => $p->category?->name ?? 'Otros')
            ->map(fn($group) => $group->map(fn($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'description' => $p->description,
                'price' => (float) $p->price,
                'comparePrice' => $p->compare_price ? (float) $p->compare_price : null,
                'points' => $p->points_earned,
                'image' => $p->image_url,
                'categorySlug' => $p->category?->slug,
            ])->values());

        // Banner promo
        $activePromos = Promotion::currentlyActive()
            ->whereNotNull('banner_image_url')
            ->orWhere(function ($q) {
                $q->where('is_active', true)
                    ->where('is_automatic', true);
            })
            ->limit(3)
            ->get(['id', 'name', 'description', 'type', 'value', 'banner_image_url']);

        $firstPromo = $activePromos->first();
        $bannerPromo = $firstPromo
            ? [
                'title' => $firstPromo->name,
                'description' => $firstPromo->description,
                'badge' => $restaurant->name,
                'image' => $firstPromo->banner_image_url,
            ]
            : [
                'title' => '30% OFF',
                'description' => 'Obtén un gran descuento en tu próximo pedido con puntos gold.',
                'badge' => $restaurant->name . ' Gold',
            ];

        // Customer data if authenticated
        $customer = auth('customer')->user();

        return Inertia::render('Client/Home', [
            'restaurantName' => $restaurant->name,
            'bannerPromo' => $bannerPromo,
            'categories' => $categories,
            'productsByCategory' => $productsByCategory,
            'activeCategory' => $categorySlug,
            'searchQuery' => $search ?? '',
            'customerName' => $customer?->name ?? 'Invitado',
            'customerPoints' => $customer ? $customer->getAvailablePoints() : 0,
        ]);
    }
}
