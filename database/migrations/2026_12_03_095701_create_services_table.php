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
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image');
            $table->json('additional_images')->nullable();
            $table->string('availability')->default('available');
            $table->string('hotel_name');
            $table->text('address');
            $table->string('contact_number');
            $table->decimal('hotel_rating', 2, 1)->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('offer')->nullable();
            $table->text('description');
            $table->json('facilities')->nullable();
            $table->boolean('status')->default(false);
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
