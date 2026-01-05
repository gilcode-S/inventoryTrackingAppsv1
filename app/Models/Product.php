<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Product extends Model
{
    //
    use SoftDeletes, LogsActivity;
     protected $casts = [
        'gallery_images' => 'array',
        'weight' => 'decimal:3',
        'dimensions' => 'array',
        'selling_price' => 'decimal:4',
        'cost_price' => 'decimal:4',
    ];
    
    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class)->orderBy('created_at', 'desc');
    }
    
    public function locationStock()
    {
        return $this->hasMany(ProductLocationStock::class);
    }
    
    public function lowStockAlerts()
    {
        return $this->hasMany(LowStockAlert::class)->where('status', '!=', 'resolved');
    }
    
    public function allAlerts()
    {
        return $this->hasMany(LowStockAlert::class);
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    
    public function mainLocationStock()
    {
        return $this->hasOne(ProductLocationStock::class)
            ->whereHas('location', function ($query) {
                $query->where('is_default', true);
            });
    }
    
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
    
    public function scopeLowStock($query)
    {
        return $query->whereColumn('quantity', '<=', 'minimum_stock_level');
    }
    
    public function scopeOutOfStock($query)
    {
        return $query->where('quantity', '<=', 0);
    }
    
    // Accessors
    public function getStockValueAttribute()
    {
        return $this->quantity * $this->cost_price;
    }
    
    public function getIsLowStockAttribute()
    {
        return $this->quantity <= $this->minimum_stock_level;
    }
    
    public function getIsOutOfStockAttribute()
    {
        return $this->quantity <= 0;
    }
    public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly(['name', 'sku', 'price', 'quantity'])
        ->logOnlyDirty()
        ->useLogName('product');
}
}
