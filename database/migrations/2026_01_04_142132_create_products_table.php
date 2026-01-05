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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null');
            $table->text('description')->nullable();
            $table->longText('specifications')->nullable();

            // Stock Information
            $table->integer('quantity')->default(0);
            $table->integer('reserved_quantity')->default(0)->comment('Quantity reserved for pending orders');
            $table->integer('available_quantity')->virtualAs('quantity - reserved_quantity');
            $table->integer('minimum_stock_level')->default(10);
            $table->integer('maximum_stock_level')->nullable();

            // Pricing
            $table->decimal('cost_price', 15, 4);
            $table->decimal('selling_price', 15, 4);
            $table->decimal('wholesale_price', 15, 4)->nullable();
            $table->decimal('discount_price', 15, 4)->nullable();
            $table->decimal('tax_rate', 5, 2)->default(0);

            // Dimensions & Weight
            $table->decimal('weight', 10, 3)->nullable()->comment('Weight in kg');
            $table->decimal('length', 10, 2)->nullable();
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();

            // Media
            $table->string('main_image')->nullable();
            $table->json('gallery_images')->nullable();

            // Status & Flags
            $table->enum('status', ['active', 'inactive', 'discontinued', 'out_of_stock'])->default('active');
            $table->boolean('is_featured')->default(false);
            $table->boolean('manage_stock')->default(true);
            $table->boolean('backorders_allowed')->default(false);

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();

            // Tracking
            $table->integer('view_count')->default(0);
            $table->integer('sold_count')->default(0);
            $table->timestamp('last_restocked_at')->nullable();
            $table->timestamp('last_sold_at')->nullable();

            // User who added
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index(['sku', 'status']);
            $table->index(['category_id', 'status']);
            $table->index(['supplier_id', 'status']);
            $table->index(['quantity', 'status']);
            $table->index(['selling_price', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
