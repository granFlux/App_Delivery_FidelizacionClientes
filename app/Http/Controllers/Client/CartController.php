<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class CartController extends Controller
{
    /**
     * Display the cart page.
     * Cart items are managed client-side in localStorage.
     */
    public function show()
    {
        $restaurant = app('current_restaurant');

        return Inertia::render('Client/Cart', [
            'restaurantName' => $restaurant->name,
            'acceptsDelivery' => $restaurant->accepts_delivery,
            'acceptsTakeaway' => $restaurant->accepts_takeaway,
        ]);
    }
}
