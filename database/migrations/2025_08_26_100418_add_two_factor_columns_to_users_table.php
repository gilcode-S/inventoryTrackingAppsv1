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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'staff', 'viewer'])->default('viewer');
            $table->json('permissions')->nullable();
            $table->string('phone')->nullable();    
            $table->string('department')->nullable();
            $table->boolean('can_manage_inventory')->default(false);
            $table->boolean('can_view_reports')->default(false);
            $table->boolean('can_export_data')->default(false);
            $table->boolean('receive_low_stock_alerts')->default(false);
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip')->nullable();
            $table->timestamp('password_changed_at')->nullable();
            
            // Add location_id WITHOUT foreign key first
            $table->unsignedBigInteger('location_id')->nullable();
        });
        
        // Add foreign key constraint ONLY if locations table exists
        if (Schema::hasTable('locations')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreign('location_id')
                    ->references('id')
                    ->on('locations')
                    ->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // First drop foreign key
            $table->dropForeign(['location_id']);
            
            // Then drop columns
            $table->dropColumn([
                'role',
                'location_id',
                'permissions',
                'phone',
                'department',
                'can_manage_inventory',
                'can_view_reports',
                'can_export_data',
                'receive_low_stock_alerts',
                'last_login_at',
                'last_login_ip',
                'password_changed_at'
            ]);
        });
    }
};