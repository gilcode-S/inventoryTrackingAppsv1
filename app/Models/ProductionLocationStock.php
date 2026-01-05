<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionLocationStock extends Model
{
    //
    protected $table = 'product_location_stock';
    
    protected $fillable = [
        'product_id', 'location_id', 'quantity', 'reserved_quantity',
        'reorder_point', 'maximum_level', 'cost_price_override',
        'selling_price_override', 'is_active'
    ];
    
    protected $casts = [
        'quantity' => 'integer',
        'reserved_quantity' => 'integer',
        'reorder_point' => 'integer',
        'maximum_level' => 'integer',
        'cost_price_override' => 'decimal:4',
        'selling_price_override' => 'decimal:4',
        'is_active' => 'boolean',
    ];
    
    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function location()
    {
        return $this->belongsTo(Location::class);
    }
    
    public function movements()
    {
        return $this->hasMany(StockMovement::class, 'product_id', 'product_id')
            ->where(function ($query) {
                $query->where('from_location_id', $this->location_id)
                    ->orWhere('to_location_id', $this->location_id);
            });
    }
    
    // Accessors
    public function getAvailableQuantityAttribute()
    {
        return $this->quantity - $this->reserved_quantity;
    }
    
    public function getIsLowStockAttribute()
    {
        return $this->available_quantity <= $this->reorder_point;
    }
    
    public function getStockValueAttribute()
    {
        $cost = $this->cost_price_override ?? $this->product->cost_price;
        return $this->quantity * $cost;
    }
    
    // Business Logic Methods
    public function reserve($quantity)
    {
        if ($this->available_quantity < $quantity) {
            throw new \Exception('Insufficient stock available');
        }
        
        $this->reserved_quantity += $quantity;
        $this->save();
    }
    
    public function release($quantity)
    {
        if ($this->reserved_quantity < $quantity) {
            throw new \Exception('Cannot release more than reserved');
        }
        
        $this->reserved_quantity -= $quantity;
        $this->save();
    }
}
