<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->comment('Unique slug, used in subdomain');
            $table->string('subdomain', 100)->unique()->nullable();
            $table->string('name');
            $table->string('restaurant_type', 50)->nullable()->comment('Gourmet, Resto Bar, Take Away, Otros');
            // Branding
            $table->string('logo_url')->nullable();
            $table->string('cover_url')->nullable();
            $table->string('primary_color', 7)->default('#1a1a1a');
            $table->string('secondary_color', 7)->nullable();
            $table->text('description')->nullable();
            // Contact
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            // Schedule
            $table->json('schedule')->nullable()->comment('JSON with opening hours per day');
            $table->boolean('accepts_delivery')->default(true);
            $table->boolean('accepts_takeaway')->default(true);
            // Points config
            $table->integer('points_per_currency')->default(10)->comment('Points earned per $1 spent');
            $table->integer('points_expiry_years')->default(2);
            $table->json('tier_rules')->nullable()->comment('Thresholds for Bronze/Silver/Gold');
            // Membresía (facturación del proveedor al restaurante)
            $table->string('membership_status', 20)->default('active')->comment('active|suspended|grace|blocked');
            $table->date('membership_expiry')->nullable();
            $table->date('grace_until')->nullable();
            // Mercado Pago config
            $table->text('mp_access_token')->nullable();
            $table->text('mp_public_key')->nullable();
            $table->string('mp_webhook_secret')->nullable();
            // Status
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
