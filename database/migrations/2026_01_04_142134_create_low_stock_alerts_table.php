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
        Schema::create('low_stock_alerts', function (Blueprint $table) {
             $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            
            // Alert Details
            $table->integer('current_quantity');
            $table->integer('minimum_quantity');
            $table->decimal('reorder_quantity', 10, 2)->nullable();
            $table->enum('alert_level', ['warning', 'critical', 'out_of_stock']);
            $table->boolean('is_notified')->default(false);
            
            // Alert Status
            $table->enum('status', ['pending', 'acknowledged', 'resolved', 'ignored'])->default('pending');
            
            // Resolution Information
            $table->timestamp('acknowledged_at')->nullable();
            $table->foreignId('acknowledged_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('resolution_notes')->nullable();
            
            // Notification Tracking
            $table->timestamp('last_notified_at')->nullable();
            $table->integer('notification_count')->default(0);
            
            $table->timestamps();
            
            // Indexes
            $table->index(['product_id', 'status']);
            $table->index(['alert_level', 'status']);
            $table->index(['created_at', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('low_stock_alerts');
    }
};
