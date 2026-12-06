<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            // Ownership
            $table->foreignId('provider_id')
                ->constrained('service_provider_profiles')
                ->cascadeOnDelete();

            // Category
            $table->foreignId('category_id')
                ->constrained('service_categories')
                ->restrictOnDelete();

            // Basic information
            $table->string('name');
            $table->string('slug')->unique();
            $table->longText('description')->nullable();

            // Pricing
            $table->decimal('price', 10, 2)->nullable();
            $table->enum('price_type', [
                'fixed',
                'hourly',
                'starting_from',
                'quotation'
            ])->default('fixed');

            // Duration
            $table->unsignedInteger('duration_minutes')->nullable();

            // Service delivery
            $table->enum('delivery_type', [
                'online',
                'provider_location',
                'customer_location'
            ]);

            $table->string('location')->nullable();

            // Images
            $table->string('banner')->nullable();

            // Booking and request options
            $table->boolean('allow_booking')->default(true);
            $table->boolean('allow_request')->default(true);

            // Status
            $table->boolean('status')->default(true);

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
