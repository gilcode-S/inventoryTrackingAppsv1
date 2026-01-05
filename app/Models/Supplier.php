<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    //
    use SoftDeletes;

      protected $fillable = [
        'name', 'company_name', 'email', 'phone', 'contact_person',
        'address', 'status', 'payment_terms'
    ];
    
    protected $casts = [
        'payment_terms' => 'integer',
    ];
    
    // Relationships
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    
    public function stockMovements()
    {
        return $this->hasManyThrough(
            StockMovement::class,
            Product::class,
            'supplier_id',
            'product_id'
        )->where('movement_type', 'purchase');
    }
    
    public function recentPurchases()
    {
        return $this->stockMovements()
            ->orderBy('created_at', 'desc')
            ->limit(10);
    }
    
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
    
    public function scopeWithProducts($query)
    {
        return $query->has('products');
    }
    
    // Accessors
    public function getTotalPurchasesAttribute()
    {
        return $this->stockMovements()->sum('total_cost');
    }
    
    public function getAverageDeliveryTimeAttribute()
    {
        // Calculate based on purchase records
        return 7; // Default days
    }
}
