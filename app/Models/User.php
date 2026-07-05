<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active', 'avatar',
        'subscription_status', 'project_limit'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    // ============================================================
    // RELATIONS
    // ============================================================

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function patients()
    {
        return $this->hasMany(Patient::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function sharedProjects()
    {
        return $this->belongsToMany(Project::class, 'project_shares')
            ->withPivot('permission')
            ->withTimestamps();
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    public function getRoleBadgeAttribute()
    {
        $badges = [
            'admin' => '<span class="badge bg-danger">Admin</span>',
            'researcher' => '<span class="badge bg-primary">Chercheur</span>',
        ];
        return $badges[$this->role] ?? $badges['researcher'];
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->is_active) {
            return '<span class="badge bg-success">Actif</span>';
        }
        return '<span class="badge bg-secondary">Inactif</span>';
    }

    public function getFullNameAttribute()
    {
        return $this->name;
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/avatars/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=0d6efd&background=0d6efd&color=fff';
    }

    // ============================================================
    // METHODS
    // ============================================================

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isActive()
    {
        return $this->is_active;
    }

    // ============================================================
    // ABONNEMENT ET LIMITES
    // ============================================================

    public function isUnlimited(): bool
    {
        return $this->subscription_status === 'unlimited';
    }

    public function getProjectLimit(): int
    {
        if ($this->isUnlimited()) {
            return PHP_INT_MAX;
        }
        return $this->project_limit ?? 3;
    }

    public function canCreateProject(): bool
    {
        if ($this->isUnlimited()) {
            return true;
        }
        $current = $this->projects()->count();
        return $current < $this->getProjectLimit();
    }

    public function getRemainingProjects(): int
    {
        if ($this->isUnlimited()) {
            return PHP_INT_MAX;
        }
        $limit = $this->getProjectLimit();
        $current = $this->projects()->count();
        return max(0, $limit - $current);
    }

    // ============================================================
    // SCOPES
    // ============================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeResearchers($query)
    {
        return $query->where('role', 'researcher');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }
}