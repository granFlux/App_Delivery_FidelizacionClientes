<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('order_number', 30)->comment('Human-readable: e.g. ORD-20250219-001');
            $table->enum('type', ['sale', 'redeem'])->default('sale');
            $table->enum('delivery_type', ['delivery', 'takeaway'])->default('delivery');
            // Amounts
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            // Points
            $table->unsignedInteger('points_used')->default(0);
            $table->decimal('points_discount', 10, 2)->default(0)->comment('$ value of points applied');
            $table->decimal('cash_amount', 10, 2)->default(0)->comment('Remaining $ to pay after points');
            // Status
            $table->enum('status', [
                'pending',       // Recién creado
                'confirmed',     // Confirmado por recepción
                'preparing',     // En cocina
                'ready',         // Listo para entregar/retirar
                'out_for_delivery', // En camino
                'delivered',     // Entregado
                'completed',     // Finalizado
                'cancelled',     // Cancelado
            ])->default('pending');
            $table->enum('payment_method', ['mercadopago', 'transfer', 'cash'])->nullable();
            $table->enum('payment_status', ['pending', 'processing', 'paid', 'failed', 'refunded'])->default('pending');
            // Delivery info
            $table->text('delivery_address')->nullable();
            $table->json('delivery_address_extra')->nullable()->comment('JSON: {apartment, floor, notes}');
            $table->string('customer_phone', 30)->nullable();
            $table->text('notes')->nullable();
            // Tracking
            $table->unsignedInteger('estimated_time_minutes')->nullable();
            $table->string('driver_name', 100)->nullable();
            $table->string('driver_phone', 30)->nullable();
            // Promo
            $table->foreignId('promotion_id')->nullable()->constrained()->nullOnDelete();
            $table->json('promotion_snapshot')->nullable()->comment('Snapshot of promo rules when applied');
            // Timestamps
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('preparing_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancelled_by', 50)->nullable();
            $table->text('cancel_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['restaurant_id', 'order_number']);
            $table->index(['restaurant_id', 'status', 'created_at']);
            $table->index(['restaurant_id', 'customer_id']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name')->comment('Denormalized for historical accuracy');
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('modifiers_price', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2);
            $table->json('selected_modifiers')->nullable()->comment('JSON array of modifier snapshots');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
