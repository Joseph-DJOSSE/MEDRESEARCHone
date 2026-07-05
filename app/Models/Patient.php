<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_number', 'nom', 'prenom', 'age', 'sexe', 'telephone',
        'adresse', 'diagnostic', 'traitement', 'observation', 'user_id',
        'project_id', 'email', 'birth_date'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function generatePatientNumber()
    {
        $last = self::orderBy('id', 'desc')->first();
        if (!$last) {
            return 'PAT-000001';
        }
        $num = intval(substr($last->patient_number, 4)) + 1;
        return 'PAT-' . str_pad($num, 6, '0', STR_PAD_LEFT);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function fieldValues()
    {
        return $this->hasMany(PatientFieldValue::class);
    }

    public function getFieldValue($fieldId)
    {
        $value = $this->fieldValues()->where('project_field_id', $fieldId)->first();
        return $value ? $value->field_value : null;
    }

    public function getFullNameAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getAgeInYearsAttribute()
    {
        if ($this->birth_date) {
            return $this->birth_date->age;
        }
        return $this->age;
    }
}