<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\RewardsCatalog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Restaurant 1: granFlux Demo ─────────────────────
        $restaurant = Restaurant::create([
            'code' => 'granflux',
            'subdomain' => 'granflux',
            'name' => 'granFlux Gourmet',
            'restaurant_type' => 'Gourmet',
            'description' => 'Experiencia gourmet con los mejores ingredientes artesanales.',
            'phone' => '+54 11 5555-1234',
            'email' => 'info@granflux.com',
            'address' => 'Av. Corrientes 1234, CABA',
            'primary_color' => '#1a1a1a',
            'schedule' => [
                'monday' => ['11:00-15:00', '19:00-23:00'],
                'tuesday' => ['11:00-15:00', '19:00-23:00'],
                'wednesday' => ['11:00-15:00', '19:00-23:00'],
                'thursday' => ['11:00-15:00', '19:00-23:00'],
                'friday' => ['11:00-15:00', '19:00-00:00'],
                'saturday' => ['12:00-00:00'],
                'sunday' => ['12:00-22:00'],
            ],
            'points_per_currency' => 10,
            'points_expiry_years' => 2,
            'tier_rules' => ['bronze' => 0, 'silver' => 5000, 'gold' => 15000],
            'membership_status' => 'active',
        ]);

        // Admin user
        User::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Admin granFlux',
            'email' => 'admin@granflux.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Receptionist
        User::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Recepcionista',
            'email' => 'recepcion@granflux.com',
            'password' => Hash::make('password'),
            'role' => 'receptionist',
        ]);

        // Kitchen
        User::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Cocina',
            'email' => 'cocina@granflux.com',
            'password' => Hash::make('password'),
            'role' => 'kitchen',
        ]);

        // Demo customers
        $customer1 = Customer::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Sarah Johnson',
            'email' => 'sarah@example.com',
            'phone' => '+54 11 5555-9876',
            'password' => Hash::make('password'),
            'tier' => 'gold',
            'total_points_earned' => 24500,
        ]);

        Customer::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Carlos Méndez',
            'email' => 'carlos@example.com',
            'phone' => '+54 11 5555-4321',
            'password' => Hash::make('password'),
            'tier' => 'silver',
            'total_points_earned' => 7800,
        ]);

        // ── Categories ──────────────────────────────────────
        $cats = [];
        $catData = [
            ['name' => 'Hamburguesas', 'slug' => 'hamburguesas', 'emoji' => '🍔', 'sort_order' => 1],
            ['name' => 'Pizzas', 'slug' => 'pizzas', 'emoji' => '🍕', 'sort_order' => 2],
            ['name' => 'Sushi', 'slug' => 'sushi', 'emoji' => '🍣', 'sort_order' => 3],
            ['name' => 'Vegano', 'slug' => 'vegano', 'emoji' => '🥗', 'sort_order' => 4],
            ['name' => 'Postres', 'slug' => 'postres', 'emoji' => '🍦', 'sort_order' => 5],
            ['name' => 'Bebidas', 'slug' => 'bebidas', 'emoji' => '🥤', 'sort_order' => 6],
        ];

        foreach ($catData as $c) {
            $cats[$c['slug']] = Category::create(array_merge($c, ['restaurant_id' => $restaurant->id]));
        }

        // ── Products ────────────────────────────────────────
        $products = [
            ['category' => 'hamburguesas', 'name' => 'Hamburguesa Doble Trufa', 'slug' => 'hamburguesa-doble-trufa', 'price' => 12.00, 'points_earned' => 120, 'is_featured' => true, 'description' => 'Doble carne, mayonesa de trufa, cebolla caramelizada, queso suizo.'],
            ['category' => 'hamburguesas', 'name' => 'Smash Burger Clásica', 'slug' => 'smash-burger-clasica', 'price' => 9.50, 'points_earned' => 95, 'description' => 'Carne smashed, cheddar, pickles, salsa secreta.'],
            ['category' => 'hamburguesas', 'name' => 'Burger BBQ Bacon', 'slug' => 'burger-bbq-bacon', 'price' => 11.00, 'points_earned' => 110, 'description' => 'Bacon ahumado, cheddar, salsa BBQ casera, aros de cebolla.'],
            ['category' => 'pizzas', 'name' => 'Pizza Napolitana Artesanal', 'slug' => 'pizza-napolitana', 'price' => 14.50, 'points_earned' => 140, 'is_featured' => true, 'description' => 'Albahaca fresca, mozzarella di bufala, tomates san marzano.'],
            ['category' => 'pizzas', 'name' => 'Pizza Cuatro Quesos', 'slug' => 'pizza-cuatro-quesos', 'price' => 15.00, 'points_earned' => 150, 'description' => 'Mozzarella, gorgonzola, parmesano, provolone.'],
            ['category' => 'sushi', 'name' => 'Combo Sushi Premium (20 pzs)', 'slug' => 'combo-sushi-premium', 'price' => 22.00, 'points_earned' => 220, 'is_featured' => true, 'description' => 'Nigiri salmón, rolls Philadelphia, tempura roll.'],
            ['category' => 'sushi', 'name' => 'Handroll Salmón Especial', 'slug' => 'handroll-salmon', 'price' => 8.00, 'points_earned' => 80, 'description' => 'Salmón fresco, palta, queso crema, nori crocante.'],
            ['category' => 'vegano', 'name' => 'Bowl Buddha Vegano', 'slug' => 'bowl-buddha-vegano', 'price' => 11.00, 'points_earned' => 110, 'description' => 'Quinoa, hummus, vegetales asados, salsa tahini.'],
            ['category' => 'postres', 'name' => 'Tiramisú Artesanal', 'slug' => 'tiramisu-artesanal', 'price' => 7.50, 'points_earned' => 75, 'description' => 'Mascarpone importado, café italiano, cacao amargo.'],
            ['category' => 'bebidas', 'name' => 'Limonada Ginger & Menta', 'slug' => 'limonada-ginger-menta', 'price' => 4.50, 'points_earned' => 45, 'description' => 'Limón natural, jengibre fresco, menta.'],
        ];

        $productModels = [];
        foreach ($products as $p) {
            $catSlug = $p['category'];
            unset($p['category']);
            $productModels[$p['slug']] = Product::create(array_merge($p, [
                'restaurant_id' => $restaurant->id,
                'category_id' => $cats[$catSlug]->id,
                'is_active' => true,
                'is_featured' => $p['is_featured'] ?? false,
            ]));
        }

        // ── Variants (sizes) ────────────────────────────────
        $burger = $productModels['hamburguesa-doble-trufa'];
        $burger->variants()->createMany([
            ['name' => 'Simple', 'value' => '150g', 'price_modifier' => -2.00, 'sort_order' => 1],
            ['name' => 'Doble', 'value' => '300g', 'price_modifier' => 0, 'sort_order' => 2],
            ['name' => 'Triple', 'value' => '450g', 'price_modifier' => 3.50, 'sort_order' => 3],
        ]);

        $pizza = $productModels['pizza-napolitana'];
        $pizza->variants()->createMany([
            ['name' => 'Personal', 'value' => '6 porciones', 'price_modifier' => -4.00, 'sort_order' => 1],
            ['name' => 'Grande', 'value' => '8 porciones', 'price_modifier' => 0, 'sort_order' => 2],
            ['name' => 'Familiar', 'value' => '12 porciones', 'price_modifier' => 5.00, 'sort_order' => 3],
        ]);

        // ── Modifiers (extras) ──────────────────────────────
        $burger->modifiers()->createMany([
            ['name' => 'Extra Queso', 'price' => 1.50, 'sort_order' => 1],
            ['name' => 'Bacon Crujiente', 'price' => 2.00, 'sort_order' => 2],
            ['name' => 'Huevo Frito', 'price' => 1.00, 'sort_order' => 3],
            ['name' => 'Guacamole', 'price' => 2.50, 'sort_order' => 4],
        ]);

        $pizza->modifiers()->createMany([
            ['name' => 'Extra Mozzarella', 'price' => 2.00, 'sort_order' => 1],
            ['name' => 'Rúcula y Parmesano', 'price' => 1.50, 'sort_order' => 2],
            ['name' => 'Jamón Serrano', 'price' => 3.00, 'sort_order' => 3],
        ]);

        // ── Rewards Catalog ─────────────────────────────────
        RewardsCatalog::create(['restaurant_id' => $restaurant->id, 'name' => 'Postre Gratis', 'description' => 'Cualquier postre del menú', 'points_required' => 500, 'cash_required' => 0]);
        RewardsCatalog::create(['restaurant_id' => $restaurant->id, 'name' => 'Combo Premium', 'description' => 'Hamburguesa + papas + bebida', 'points_required' => 1200, 'cash_required' => 0]);
        RewardsCatalog::create(['restaurant_id' => $restaurant->id, 'name' => 'Pizza Grande', 'description' => 'Cualquier pizza grande', 'points_required' => 800, 'cash_required' => 2.50]);
        RewardsCatalog::create(['restaurant_id' => $restaurant->id, 'name' => 'Cena para 2', 'description' => '2 platos principales + 2 bebidas + postre', 'points_required' => 3000, 'cash_required' => 5.00]);

        // ── Points Ledger (demo entries for Sarah) ──────────
        $restaurant->refresh();
        \App\Models\PointsLedger::create([
            'restaurant_id' => $restaurant->id,
            'customer_id' => $customer1->id,
            'type' => 'earn',
            'points' => 2500,
            'description' => 'Compra inicial de bienvenida',
            'expires_at' => now()->addYears(2),
        ]);

        // ── Restaurant 2: Quick Bites (second tenant) ───────
        $restaurant2 = Restaurant::create([
            'code' => 'quickbites',
            'subdomain' => 'quickbites',
            'name' => 'Quick Bites',
            'restaurant_type' => 'Take Away',
            'description' => 'Comida rápida de calidad para llevar.',
            'phone' => '+54 11 5555-5678',
            'primary_color' => '#2d5a27',
            'points_per_currency' => 5,
            'points_expiry_years' => 1,
            'tier_rules' => ['bronze' => 0, 'silver' => 3000, 'gold' => 10000],
            'membership_status' => 'active',
        ]);

        User::create([
            'restaurant_id' => $restaurant2->id,
            'name' => 'Admin Quick Bites',
            'email' => 'admin@quickbites.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $cat = Category::create([
            'restaurant_id' => $restaurant2->id,
            'name' => 'Sándwiches',
            'slug' => 'sandwiches',
            'emoji' => '🥪',
            'sort_order' => 1,
        ]);

        Product::create([
            'restaurant_id' => $restaurant2->id,
            'category_id' => $cat->id,
            'name' => 'Club Sándwich Premium',
            'slug' => 'club-sandwich-premium',
            'price' => 8.50,
            'points_earned' => 42,
            'description' => 'Triple pan tostado, pollo grillado, bacon, huevo, lechuga, tomate.',
            'is_active' => true,
            'is_featured' => true,
        ]);
    }
}
