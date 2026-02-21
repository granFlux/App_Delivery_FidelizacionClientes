<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('password');
            $table->enum('tier', ['bronze', 'silver', 'gold'])->default('bronze');
            $table->unsignedInteger('total_points_earned')->default(0)->comment('Cache: cumulative points earned');
            $table->boolean('is_active')->default(true);
            $table->text('default_address')->nullable();
            $table->json('address_extra')->nullable()->comment('JSON: {apartment, floor, notes}');
            $table->rememberToken();
            $table->timestamps();

            $table->unique(['restaurant_id', 'email']);
            $table->index(['restaurant_id', 'phone']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
