<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasApiTokens, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'location_id',
        'permissions',
        'phone',
        'department',
        'can_manage_inventory',
        'can_view_reports',
        'can_export_data',
        'receive_low_stock_alerts',
        'email_verified_at'
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'permissions' => 'array',
        'can_manage_inventory' => 'boolean',
        'can_view_reports' => 'boolean',
        'can_export_data' => 'boolean',
        'receive_low_stock_alerts' => 'boolean',
        'last_login_at' => 'datetime',
        'password_changed_at' => 'datetime',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function createdProducts()
    {
        return $this->hasMany(Product::class, 'created_by');
    }

    public function updatedProducts()
    {
        return $this->hasMany(Product::class, 'updated_by');
    }

    public function acknowledgedAlerts()
    {
        return $this->hasMany(LowStockAlert::class, 'acknowledged_by');
    }

    public function resolvedAlerts()
    {
        return $this->hasMany(LowStockAlert::class, 'resolved_by');
    }

    public function activityLogs()
    {
        return $this->morphMany(ActivityLog::class, 'causer');
    }

    // Scopes
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeStaff($query)
    {
        return $query->where('role', 'staff');
    }

    public function scopeViewers($query)
    {
        return $query->where('role', 'viewer');
    }

    public function scopeCanManageInventory($query)
    {
        return $query->where('can_manage_inventory', true);
    }

    // Accessors
    public function getIsAdminAttribute()
    {
        return $this->role === 'admin';
    }

    public function getIsStaffAttribute()
    {
        return $this->role === 'staff';
    }

    public function getIsViewerAttribute()
    {
        return $this->role === 'viewer';
    }

    public function getRecentActivityAttribute()
    {
        return $this->stockMovements()
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    // Permission Methods
    public function hasPermission($permission)
    {
        if ($this->is_admin) {
            return true;
        }

        $permissions = $this->permissions ?? [];
        return in_array($permission, $permissions);
    }

    public function canViewDashboard()
    {
        return $this->is_admin || $this->is_staff || $this->is_viewer;
    }

    public function canManageProducts()
    {
        return $this->is_admin || $this->is_staff;
    }

    public function canViewReports()
    {
        return $this->is_admin || $this->can_view_reports;
    }
}
