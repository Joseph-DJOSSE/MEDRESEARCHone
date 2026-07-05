<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectShare extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'user_id', 'permission'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hasPermission($required)
    {
        $levels = ['view' => 1, 'edit' => 2, 'admin' => 3];
        return $levels[$this->permission] >= $levels[$required];
    }

    public function getPermissionLabelAttribute()
    {
        $labels = [
            'view' => '🔍 Consultation',
            'edit' => '✏️ Édition',
            'admin' => '👑 Administration'
        ];
        return $labels[$this->permission] ?? $this->permission;
    }

    public function getPermissionBadgeAttribute()
    {
        $badges = [
            'view' => '<span class="badge bg-info">Consultation</span>',
            'edit' => '<span class="badge bg-warning">Édition</span>',
            'admin' => '<span class="badge bg-danger">Administration</span>'
        ];
        return $badges[$this->permission] ?? $this->permission;
    }
}