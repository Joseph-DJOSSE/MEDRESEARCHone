<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'project_key', 'status', 'color', 'user_id',
        'show_nom', 'show_prenom', 'show_age', 'show_sexe',
        'show_telephone', 'show_email', 'show_adresse', 'show_birth_date',
        'show_diagnostic', 'show_traitement', 'show_observation',
        'required_telephone', 'required_email', 'required_adresse',
        'required_birth_date', 'required_diagnostic', 'required_traitement',
        'required_observation'
    ];

    public static function generateProjectKey()
    {
        $last = self::orderBy('id', 'desc')->first();
        if (!$last) {
            return 'PRJ-000001';
        }
        $num = intval(substr($last->project_key, 4)) + 1;
        return 'PRJ-' . str_pad($num, 6, '0', STR_PAD_LEFT);
    }

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function patients()
    {
        return $this->hasMany(Patient::class);
    }

    public function fields()
    {
        return $this->hasMany(ProjectField::class)->orderBy('field_order');
    }

    public function activeFields()
    {
        return $this->hasMany(ProjectField::class)->where('is_active', true)->orderBy('field_order');
    }

    public function sharedUsers()
    {
        return $this->belongsToMany(User::class, 'project_shares')
            ->withPivot('permission')
            ->withTimestamps();
    }

    // Accesseurs
    public function getTotalPatientsAttribute()
    {
        return $this->patients()->count();
    }

    public function getPatientsTodayAttribute()
    {
        return $this->patients()->whereDate('created_at', today())->count();
    }

    public function getStatusBadgeAttribute()
    {
        $colors = ['actif' => 'success', 'archivé' => 'warning', 'terminé' => 'secondary'];
        return '<span class="badge bg-' . ($colors[$this->status] ?? 'secondary') . '">' . $this->status . '</span>';
    }

    public function getActiveBaseFieldsAttribute()
    {
        $fields = [];
        if ($this->show_nom) $fields[] = 'nom';
        if ($this->show_prenom) $fields[] = 'prenom';
        if ($this->show_age) $fields[] = 'age';
        if ($this->show_sexe) $fields[] = 'sexe';
        if ($this->show_telephone) $fields[] = 'telephone';
        if ($this->show_email) $fields[] = 'email';
        if ($this->show_adresse) $fields[] = 'adresse';
        if ($this->show_birth_date) $fields[] = 'birth_date';
        if ($this->show_diagnostic) $fields[] = 'diagnostic';
        if ($this->show_traitement) $fields[] = 'traitement';
        if ($this->show_observation) $fields[] = 'observation';
        return $fields;
    }

    public function getRequiredFieldsAttribute()
    {
        $fields = [];
        if ($this->required_telephone) $fields[] = 'telephone';
        if ($this->required_email) $fields[] = 'email';
        if ($this->required_adresse) $fields[] = 'adresse';
        if ($this->required_birth_date) $fields[] = 'birth_date';
        if ($this->required_diagnostic) $fields[] = 'diagnostic';
        if ($this->required_traitement) $fields[] = 'traitement';
        if ($this->required_observation) $fields[] = 'observation';
        return $fields;
    }

    // Permissions
    public function hasAccess($userId)
    {
        return $this->user_id === $userId || $this->sharedUsers()->where('user_id', $userId)->exists();
    }

    public function getPermission($userId)
    {
        if ($this->user_id === $userId) {
            return 'admin';
        }
        $share = $this->sharedUsers()->where('user_id', $userId)->first();
        return $share ? $share->pivot->permission : null;
    }

    public function shareWith($userId, $permission = 'view')
    {
        if (!$this->hasAccess($userId)) {
            $this->sharedUsers()->attach($userId, ['permission' => $permission]);
            return true;
        }
        return false;
    }

    public function updatePermission($userId, $permission)
    {
        if ($this->sharedUsers()->where('user_id', $userId)->exists()) {
            $this->sharedUsers()->updateExistingPivot($userId, ['permission' => $permission]);
            return true;
        }
        return false;
    }

    public function removeAccess($userId)
    {
        if ($this->sharedUsers()->where('user_id', $userId)->exists()) {
            $this->sharedUsers()->detach($userId);
            return true;
        }
        return false;
    }

    public function getAllUsersWithAccess()
    {
        $users = collect();
        $users->push($this->user);
        foreach ($this->sharedUsers as $user) {
            $users->push($user);
        }
        return $users;
    }

    public function canEdit($userId)
    {
        $permission = $this->getPermission($userId);
        return in_array($permission, ['edit', 'admin']);
    }

    public function canAdmin($userId)
    {
        $permission = $this->getPermission($userId);
        return $permission === 'admin';
    }
}