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
        Schema::create('products_location_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('location_id')->constrained()->onDelete('cascade');

            // Stock Information
            $table->integer('quantity')->default(0);
            $table->integer('reserved_quantity')->default(0);
            $table->integer('available_quantity')->virtualAs('quantity - reserved_quantity');
            $table->integer('reorder_point')->default(10);
            $table->integer('maximum_level')->nullable();

            // Pricing Override (optional per location)
            $table->decimal('cost_price_override', 15, 4)->nullable();
            $table->decimal('selling_price_override', 15, 4)->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Composite unique index
            $table->unique(['product_id', 'location_id']);

            // Indexes for performance
            $table->index(['location_id', 'quantity']);
            $table->index(['product_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products_location_stock');
    }
};
