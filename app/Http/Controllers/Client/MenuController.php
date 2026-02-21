<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MenuController extends Controller
{
    /**
     * Display the menu page with products grouped by category.
     */
    public function index(Request $request)
    {
        $restaurant = app('current_restaurant');
        $search = $request->query('search');
        $categorySlug = $request->query('category');

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'emoji']);

        // Build products query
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

        // Group products by category for the menu view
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

        return Inertia::render('Client/Menu', [
            'categories' => $categories,
            'productsByCategory' => $productsByCategory,
            'activeCategory' => $categorySlug,
            'searchQuery' => $search ?? '',
            'restaurantName' => $restaurant->name,
            'restaurantDescription' => $restaurant->description,
            'restaurantCover' => $restaurant->cover_url,
        ]);
    }

    /**
     * Display product detail with variants and modifiers.
     */
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'category:id,name',
                'variants' => function ($q) {
                    $q->where('is_active', true)->orderBy('sort_order');
                },
                'modifiers' => function ($q) {
                    $q->where('is_active', true)->orderBy('sort_order');
                }
            ])
            ->firstOrFail();

        // Get related products from same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'price' => (float) $p->price,
                'points' => $p->points_earned,
                'image' => $p->image_url,
            ]);

        return Inertia::render('Client/ProductDetail', [
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => (float) $product->price,
                'comparePrice' => $product->compare_price ? (float) $product->compare_price : null,
                'points' => $product->points_earned,
                'image' => $product->image_url,
                'category' => $product->category?->name,
                'variants' => $product->variants->map(fn($v) => [
                    'id' => $v->id,
                    'name' => $v->name,
                    'value' => $v->value,
                    'priceModifier' => (float) $v->price_modifier,
                ]),
                'modifiers' => $product->modifiers->map(fn($m) => [
                    'id' => $m->id,
                    'name' => $m->name,
                    'price' => (float) $m->price,
                    'isRequired' => $m->is_required,
                    'maxQty' => $m->max_qty,
                ]),
            ],
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
