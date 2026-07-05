<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectField extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'field_name', 'field_type', 'field_options',
        'is_required', 'field_order', 'placeholder', 'help_text', 'is_active'
    ];

    protected $casts = [
        'field_options' => 'array',
        'is_required' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function patientValues()
    {
        return $this->hasMany(PatientFieldValue::class);
    }

    public static function getFieldTypes()
    {
        return [
            'text' => 'Texte',
            'number' => 'Nombre',
            'date' => 'Date',
            'select' => 'Liste déroulante (choix unique)',
            'multiselect' => 'Liste déroulante (choix multiples)',
            'checkbox_yesno' => 'Oui / Non',
            'textarea' => 'Zone de texte',
            'email' => 'Email',
            'phone' => 'Téléphone',
        ];
    }

    public function getInputHtmlAttribute()
    {
        $name = 'fields[' . $this->id . ']';
        $required = $this->is_required ? 'required' : '';
        $placeholder = $this->placeholder ? 'placeholder="' . $this->placeholder . '"' : '';

        $html = '<div class="mb-3">';
        $html .= '<label class="form-label fw-semibold">' . $this->field_name;
        if ($this->is_required) {
            $html .= ' <span class="text-danger">*</span>';
        }
        $html .= '</label>';

        switch ($this->field_type) {
            case 'text':
            case 'email':
            case 'phone':
                $type = $this->field_type === 'email' ? 'email' : ($this->field_type === 'phone' ? 'tel' : 'text');
                $html .= '<input type="' . $type . '" class="form-control" name="' . $name . '" ' . $required . ' ' . $placeholder . '>';
                break;

            case 'number':
                $html .= '<input type="number" class="form-control" name="' . $name . '" step="any" ' . $required . ' ' . $placeholder . '>';
                break;

            case 'date':
                $html .= '<input type="date" class="form-control" name="' . $name . '" ' . $required . '>';
                break;

            case 'textarea':
                $html .= '<textarea class="form-control" name="' . $name . '" rows="3" ' . $required . ' ' . $placeholder . '></textarea>';
                break;

            case 'select':
                $options = json_decode($this->field_options, true) ?? [];
                $html .= '<select class="form-select" name="' . $name . '" ' . $required . '>';
                $html .= '<option value="">Sélectionner...</option>';
                foreach ($options as $option) {
                    $html .= '<option value="' . $option . '">' . $option . '</option>';
                }
                $html .= '</select>';
                break;

            case 'multiselect':
                $options = json_decode($this->field_options, true) ?? [];
                $html .= '<select class="form-select" name="' . $name . '[]" multiple ' . $required . '>';
                $html .= '<option value="" disabled>Sélectionner...</option>';
                foreach ($options as $option) {
                    $html .= '<option value="' . $option . '">' . $option . '</option>';
                }
                $html .= '</select>';
                if ($this->is_required) {
                    $html .= '<small class="text-danger d-block mt-1">⚠️ Sélectionnez au moins une option</small>';
                } else {
                    $html .= '<small class="text-muted d-block mt-1">💡 Maintenez Ctrl (ou Cmd) pour sélectionner plusieurs options</small>';
                }
                break;

            case 'checkbox_yesno':
                $html .= '<div class="form-check form-check-inline">';
                $html .= '<input type="radio" class="form-check-input" name="' . $name . '" value="1" ' . $required . ' id="yes_' . $this->id . '">';
                $html .= '<label class="form-check-label" for="yes_' . $this->id . '">Oui</label>';
                $html .= '</div>';
                $html .= '<div class="form-check form-check-inline">';
                $html .= '<input type="radio" class="form-check-input" name="' . $name . '" value="0" ' . $required . ' id="no_' . $this->id . '">';
                $html .= '<label class="form-check-label" for="no_' . $this->id . '">Non</label>';
                $html .= '</div>';
                break;
        }

        if ($this->help_text) {
            $html .= '<small class="text-muted d-block mt-1">' . $this->help_text . '</small>';
        }

        $html .= '</div>';

        return $html;
    }

    public function formatValue($value)
    {
        if ($this->field_type === 'multiselect') {
            if (is_array($value)) {
                return implode(', ', $value);
            }
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return implode(', ', $decoded);
            }
            return $value;
        }

        if ($this->field_type === 'checkbox_yesno') {
            return $value == 1 ? 'Oui' : ($value === '0' ? 'Non' : 'Non renseigné');
        }

        return $value;
    }
}