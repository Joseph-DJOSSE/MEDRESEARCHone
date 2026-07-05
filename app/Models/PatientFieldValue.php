<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientFieldValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id', 'project_field_id', 'field_value'
    ];

    protected $casts = [
        'field_value' => 'json',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function field()
    {
        return $this->belongsTo(ProjectField::class, 'project_field_id');
    }
}