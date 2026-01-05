<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    //
    protected $fillable = [
        'product_id',
        'movement_type',
        'quantity',
        'unit_cost',
        'total_cost',
        'reference_number',
        'reference_type',
        'reference_id',
        'from_location_id',
        'to_location_id',
        'reason',
        'notes',
        'previous_quantity',
        'new_quantity',
        'user_id'
    ];

    protected $casts = [
        'unit_cost' => 'decimal:4',
        'total_cost' => 'decimal:4',
        'previous_quantity' => 'integer',
        'new_quantity' => 'integer',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fromLocation()
    {
        return $this->belongsTo(Location::class, 'from_location_id');
    }

    public function toLocation()
    {
        return $this->belongsTo(Location::class, 'to_location_id');
    }

    public function reference()
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeIncoming($query)
    {
        return $query->whereIn('movement_type', ['purchase', 'return', 'transfer_in', 'production']);
    }

    public function scopeOutgoing($query)
    {
        return $query->whereIn('movement_type', ['sale', 'damage', 'transfer_out', 'sample']);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth()
        ]);
    }

    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    // Accessors
    public function getMovementTypeLabelAttribute()
    {
        $labels = [
            'purchase' => 'Purchase',
            'sale' => 'Sale',
            'return' => 'Return',
            'adjustment' => 'Adjustment',
            'transfer_in' => 'Transfer In',
            'transfer_out' => 'Transfer Out',
            'damage' => 'Damage',
            'expired' => 'Expired',
            'sample' => 'Sample',
            'production' => 'Production',
            'disassembly' => 'Disassembly',
        ];

        return $labels[$this->movement_type] ?? $this->movement_type;
    }

    public function getIsIncomingAttribute()
    {
        return in_array($this->movement_type, ['purchase', 'return', 'transfer_in', 'production']);
    }

    public function getIsOutgoingAttribute()
    {
        return in_array($this->movement_type, ['sale', 'damage', 'transfer_out', 'sample', 'expired']);
    }
}
