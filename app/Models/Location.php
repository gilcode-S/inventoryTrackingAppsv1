<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Location extends Model
{
    //
    use SoftDeletes;
    protected $fillable = [
        'name',
        'code',
        'type',
        'contact_person',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'is_default',
        'is_active',
        'latitude',
        'longitude'
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Relationships
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_location_stock')
            ->withPivot('quantity', 'reserved_quantity', 'reorder_point', 'maximum_level')
            ->withTimestamps();
    }

    public function stockMovementsFrom()
    {
        return $this->hasMany(StockMovement::class, 'from_location_id');
    }

    public function stockMovementsTo()
    {
        return $this->hasMany(StockMovement::class, 'to_location_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function productStock()
    {
        return $this->hasMany(ProductLocationStock::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWarehouses($query)
    {
        return $query->where('type', 'warehouse');
    }

    public function scopeStores($query)
    {
        return $query->where('type', 'store');
    }

    // Accessors
    public function getTotalStockValueAttribute()
    {
        return $this->productStock()->with('product')->get()
            ->sum(function ($stock) {
                return $stock->quantity * ($stock->product->cost_price ?? 0);
            });
    }

    public function getLowStockItemsCountAttribute()
    {
        return $this->productStock()
            ->whereColumn('quantity', '<=', 'reorder_point')
            ->count();
    }
}
