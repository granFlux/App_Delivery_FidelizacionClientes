<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Promotions need to be created before orders (FK reference)
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['percentage', 'fixed', 'free_delivery', 'buy_x_get_y', 'double_points'])->default('percentage');
            $table->decimal('value', 10, 2)->nullable()->comment('% or fixed amount');
            $table->decimal('min_order_amount', 10, 2)->nullable();
            $table->string('code', 30)->nullable()->comment('Coupon code, null = automatic');
            $table->json('applicable_products')->nullable()->comment('null = all products');
            $table->json('applicable_categories')->nullable();
            $table->unsignedInteger('max_uses')->nullable()->comment('null = unlimited');
            $table->unsignedInteger('current_uses')->default(0);
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_automatic')->default(false)->comment('Auto-apply without code');
            $table->string('banner_image_url')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['restaurant_id', 'is_active', 'starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
