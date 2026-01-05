<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    //
    protected $table = 'activity_logs';

    protected $fillable = [
        'log_name',
        'description',
        'subject_type',
        'subject_id',
        'causer_type',
        'causer_id',
        'properties',
        'old_values',
        'new_values',
        'batch_uuid',
        'event',
        'action',
        'ip_address',
        'user_agent',
        'url',
        'method',
        'tags'
    ];

    protected $casts = [
        'properties' => 'array',
        'old_values' => 'array',
        'new_values' => 'array',
        'tags' => 'array',
    ];

    // Relationships
    public function subject()
    {
        return $this->morphTo();
    }

    public function causer()
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeForProduct($query, $productId)
    {
        return $query->where('subject_type', Product::class)
            ->where('subject_id', $productId);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('causer_type', User::class)
            ->where('causer_id', $userId);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeByEvent($query, $event)
    {
        return $query->where('event', $event);
    }
}
