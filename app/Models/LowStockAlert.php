<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LowStockAlert extends Model
{
    //
    protected $fillable = [
        'product_id', 'current_quantity', 'minimum_quantity',
        'reorder_quantity', 'alert_level', 'is_notified', 'status',
        'acknowledged_at', 'acknowledged_by', 'resolved_at',
        'resolved_by', 'resolution_notes', 'last_notified_at',
        'notification_count'
    ];
    
    protected $casts = [
        'current_quantity' => 'integer',
        'minimum_quantity' => 'integer',
        'reorder_quantity' => 'decimal:2',
        'is_notified' => 'boolean',
        'acknowledged_at' => 'datetime',
        'resolved_at' => 'datetime',
        'last_notified_at' => 'datetime',
        'notification_count' => 'integer',
    ];
    
    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function acknowledgedBy()
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }
    
    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
    
    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
    
    public function scopeCritical($query)
    {
        return $query->where('alert_level', 'critical');
    }
    
    public function scopeUnnotified($query)
    {
        return $query->where('is_notified', false);
    }
    
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
    
    // Business Logic
    public function markAsNotified()
    {
        $this->update([
            'is_notified' => true,
            'last_notified_at' => now(),
            'notification_count' => $this->notification_count + 1,
        ]);
    }
    
    public function acknowledge(User $user)
    {
        $this->update([
            'status' => 'acknowledged',
            'acknowledged_at' => now(),
            'acknowledged_by' => $user->id,
        ]);
    }
    
    public function resolve(User $user, $notes = null)
    {
        $this->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'resolved_by' => $user->id,
            'resolution_notes' => $notes,
        ]);
    }
}
