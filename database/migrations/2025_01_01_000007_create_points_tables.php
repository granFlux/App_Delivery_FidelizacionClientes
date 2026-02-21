<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('points_ledger', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['earn', 'redeem', 'expire', 'adjust'])->index();
            $table->integer('points')->comment('Positive for earn, negative for redeem/expire');
            $table->text('description')->nullable();
            $table->timestamp('expires_at')->nullable()->comment('Null for redeem/expire entries');
            $table->timestamps();

            $table->index(['restaurant_id', 'customer_id', 'type']);
            $table->index(['expires_at']);
        });

        Schema::create('rewards_catalog', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_url')->nullable();
            $table->unsignedInteger('points_required');
            $table->decimal('cash_required', 10, 2)->default(0)->comment('Extra $ needed besides points');
            $table->string('price_update_group', 50)->nullable();
            $table->unsignedInteger('stock_qty')->nullable()->comment('null = unlimited');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['restaurant_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rewards_catalog');
        Schema::dropIfExists('points_ledger');
    }
};
