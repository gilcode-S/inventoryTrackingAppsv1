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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            
            // Add product_id WITHOUT constraint first
            $table->unsignedBigInteger('product_id');
            
            // Movement Details
            $table->enum('movement_type', [
                'purchase', 'sale', 'return', 'adjustment',
                'transfer_in', 'transfer_out', 'damage', 'expired',
                'sample', 'production', 'disassembly'
            ]);
            
            $table->integer('quantity');
            $table->decimal('unit_cost', 15, 4)->nullable();
            $table->decimal('total_cost', 15, 4)->nullable();
            
            // Reference Information
            $table->string('reference_number')->nullable();
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            
            // Location IDs without constraints first
            $table->unsignedBigInteger('from_location_id')->nullable();
            $table->unsignedBigInteger('to_location_id')->nullable();
            
            // Additional Details
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();
            
            // Stock Levels Before/After
            $table->integer('previous_quantity')->default(0);
            $table->integer('new_quantity')->default(0);
            
            // User Tracking
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['product_id', 'movement_type']);
            $table->index(['reference_number', 'reference_type']);
            $table->index(['created_at', 'movement_type']);
            $table->index(['user_id', 'created_at']);
        });
        
        // Add foreign key constraints ONLY after tables exist
        $this->addForeignKeys();
    }
    
    /**
     * Add foreign key constraints separately
     */
    protected function addForeignKeys(): void
    {
        // Add product foreign key
        if (Schema::hasTable('products')) {
            Schema::table('stock_movements', function (Blueprint $table) {
                $table->foreign('product_id')
                    ->references('id')
                    ->on('products')
                    ->onDelete('cascade');
            });
        }
        
        // Add location foreign keys
        if (Schema::hasTable('locations')) {
            Schema::table('stock_movements', function (Blueprint $table) {
                $table->foreign('from_location_id')
                    ->references('id')
                    ->on('locations')
                    ->onDelete('set null');
                    
                $table->foreign('to_location_id')
                    ->references('id')
                    ->on('locations')
                    ->onDelete('set null');
            });
        }
        
        // Add user foreign key
        if (Schema::hasTable('users')) {
            Schema::table('stock_movements', function (Blueprint $table) {
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign keys first
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['from_location_id']);
            $table->dropForeign(['to_location_id']);
            $table->dropForeign(['user_id']);
        });
        
        // Then drop table
        Schema::dropIfExists('stock_movements');
    }
};