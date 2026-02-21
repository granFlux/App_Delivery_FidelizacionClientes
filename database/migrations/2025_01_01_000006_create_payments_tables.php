<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            // Mercado Pago correlation
            $table->string('mp_payment_id')->nullable()->comment('Mercado Pago payment ID');
            $table->string('mp_preference_id')->nullable()->comment('Checkout Pro preference');
            $table->string('mp_external_reference')->nullable();
            // Status & amounts
            $table->enum('status', ['pending', 'approved', 'rejected', 'refunded', 'cancelled', 'in_process'])->default('pending');
            $table->decimal('amount', 10, 2);
            $table->decimal('net_amount', 10, 2)->nullable()->comment('After MP fees');
            $table->string('currency', 3)->default('ARS');
            // Metadata
            $table->string('payment_method_type', 50)->nullable()->comment('credit_card, debit_card, etc.');
            $table->json('raw_webhook_payload')->nullable()->comment('Last webhook payload for debugging');
            $table->string('idempotency_key')->nullable()->unique()->comment('Prevent duplicate processing');
            $table->timestamps();

            $table->index(['restaurant_id', 'order_id']);
            $table->index('mp_payment_id');
        });

        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('receipt_url')->comment('Image/PDF of transfer receipt');
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['restaurant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfers');
        Schema::dropIfExists('payments');
    }
};
