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
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            
            // Use separate columns instead of morphs() for more control
            $table->string('notifiable_type')->nullable();
            $table->unsignedBigInteger('notifiable_id')->nullable();
            
            $table->json('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['notifiable_type', 'notifiable_id']);
            $table->index('read_at');
            $table->index(['type', 'read_at']);
            $table->index('created_at');
        });
        
        // Note: We don't add foreign key constraints for polymorphic relationships
        // as they can reference multiple tables (users, products, suppliers, etc.)
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};