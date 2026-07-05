<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Project;
use App\Models\PatientFieldValue;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PatientController extends Controller
{
    // ============================================================
    // PRIVATE METHODS
    // ============================================================

    private function getActiveProject()
    {
        $projectId = Session::get('active_project_id');

        if (!$projectId) {
            abort(403, 'Aucun projet sélectionné.');
        }

        $project = Project::where('user_id', Auth::id())
            ->where('id', $projectId)
            ->first();

        if (!$project) {
            abort(403, 'Projet non trouvé.');
        }

        return $project;
    }

    private function authorizePatient(Patient $patient)
    {
        if ($patient->user_id !== Auth::id()) {
            abort(403, 'Vous n\'avez pas accès à ce patient.');
        }
    }

    private function validatePatient(Request $request)
    {
        return $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0|max:150',
            'sexe' => 'required|in:Homme,Femme',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'diagnostic' => 'nullable|string|max:255',
            'traitement' => 'nullable|string',
            'observation' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'birth_date' => 'nullable|date',
        ]);
    }

    private function saveFieldValue($patientId, $fieldId, $value)
    {
        $fieldValue = PatientFieldValue::where('patient_id', $patientId)
            ->where('project_field_id', $fieldId)
            ->first();

        if ($fieldValue) {
            $fieldValue->update(['field_value' => $value]);
        } else {
            PatientFieldValue::create([
                'patient_id' => $patientId,
                'project_field_id' => $fieldId,
                'field_value' => $value,
            ]);
        }
    }

    private function deleteFieldValue($patientId, $fieldId)
    {
        PatientFieldValue::where('patient_id', $patientId)
            ->where('project_field_id', $fieldId)
            ->delete();
    }

    private function validateCustomFields($project, $customFields)
    {
        foreach ($project->activeFields as $field) {
            if ($field->is_required) {
                $value = $customFields[$field->id] ?? null;

                if ($field->field_type === 'multiselect') {
                    if (empty($value) || !is_array($value) || count($value) === 0) {
                        return 'Le champ "' . $field->field_name . '" est obligatoire. Veuillez sélectionner au moins une option.';
                    }
                } elseif ($field->field_type === 'checkbox_yesno') {
                    if ($value === null || $value === '') {
                        return 'Le champ "' . $field->field_name . '" est obligatoire.';
                    }
                } elseif (empty($value) && $value !== '0') {
                    return 'Le champ "' . $field->field_name . '" est obligatoire.';
                }
            }
        }
        return null;
    }

    /**
     * Génère un tableau Excel pour l'export (CORRIGÉ)
     */
    private function generateExcelExport($patients, $project, $title = 'patients')
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // En-têtes
        $headers = ['Numéro', 'Nom', 'Prénom', 'Âge', 'Sexe', 'Téléphone', 'Email', 'Adresse', 'Diagnostic', 'Traitement', 'Observation'];

        foreach ($project->activeFields as $field) {
            $headers[] = $field->field_name;
        }

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $col++;
        }

        $lastCol = chr(ord('A') + count($headers) - 1);
        $sheet->getStyle('A1:' . $lastCol . '1')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('0d6efd');
        $sheet->getStyle('A1:' . $lastCol . '1')->getFont()->setColor(
            new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE)
        );

        $row = 2;
        foreach ($patients as $patient) {
            $data = [
                $patient->patient_number,
                $patient->nom,
                $patient->prenom,
                $patient->age,
                $patient->sexe,
                $patient->telephone,
                $patient->email,
                $patient->adresse,
                $patient->diagnostic,
                $patient->traitement,
                $patient->observation,
            ];

            foreach ($project->activeFields as $field) {
                $value = $patient->getFieldValue($field->id);

                if ($field->field_type === 'multiselect') {
                    // Si la valeur est déjà un tableau (grâce au cast JSON)
                    if (is_array($value)) {
                        $data[] = implode('; ', $value);
                    } else {
                        // Sinon, essayer de décoder le JSON
                        $decoded = json_decode($value, true);
                        if (is_array($decoded)) {
                            $data[] = implode('; ', $decoded);
                        } else {
                            $data[] = $value;
                        }
                    }
                } else {
                    $data[] = $value;
                }
            }

            $col = 'A';
            foreach ($data as $value) {
                // S'assurer que la valeur est une chaîne (si c'est un tableau, on l'implose)
                if (is_array($value)) {
                    $sheet->setCellValue($col . $row, implode('; ', $value));
                } else {
                    $sheet->setCellValue($col . $row, $value);
                }
                $col++;
            }
            $row++;
        }

        $sheet->getStyle('A1:' . $lastCol . ($row - 1))->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        return $spreadsheet;
    }

    private function getExampleValue($field)
    {
        switch ($field->field_type) {
            case 'text':
            case 'email':
            case 'phone':
                return 'Exemple ' . $field->field_name;
            case 'number':
                return rand(1, 100);
            case 'date':
                return date('Y-m-d');
            case 'select':
                $options = json_decode($field->field_options, true) ?? [];
                return !empty($options) ? $options[0] : 'Option 1';
            case 'checkbox_yesno':
                return 'Oui';
            case 'multiselect':
                $options = json_decode($field->field_options, true) ?? [];
                return !empty($options) ? implode('; ', array_slice($options, 0, 2)) : 'Option 1; Option 2';
            case 'textarea':
                return 'Exemple de texte pour ' . $field->field_name;
            default:
                return 'Exemple';
        }
    }

    private function removeAccents($string)
    {
        $accents = [
            'à', 'á', 'â', 'ã', 'ä', 'å', 'æ', 'ç', 'è', 'é', 'ê', 'ë',
            'ì', 'í', 'î', 'ï', 'ð', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø',
            'ù', 'ú', 'û', 'ü', 'ý', 'þ', 'ÿ', 'š', 'ž', 'œ', 'Œ', 'Š', 'Ž'
        ];
        $sansAccents = [
            'a', 'a', 'a', 'a', 'a', 'a', 'ae', 'c', 'e', 'e', 'e', 'e',
            'i', 'i', 'i', 'i', 'd', 'n', 'o', 'o', 'o', 'o', 'o', 'o',
            'u', 'u', 'u', 'u', 'y', 'th', 'y', 's', 'z', 'oe', 'OE', 'S', 'Z'
        ];
        return str_replace($accents, $sansAccents, $string);
    }

    private function findColumnIndex($headers, $fieldName)
    {
        $fieldName = trim($fieldName);
        $fieldNameLower = strtolower($fieldName);
        $fieldNameClean = $this->removeAccents($fieldNameLower);

        foreach ($headers as $index => $header) {
            $headerClean = trim($header);
            $headerLower = strtolower($headerClean);
            $headerClean = $this->removeAccents($headerLower);

            if ($headerLower === $fieldNameLower) return $index;
            if ($headerClean === $fieldNameClean) return $index;
            if (strpos($headerLower, $fieldNameLower) !== false) return $index;
            if (str_replace(' ', '', $headerLower) === str_replace(' ', '', $fieldNameLower)) return $index;
        }

        return false;
    }


    // ============================================================
    // PUBLIC METHODS - INDEX
    // ============================================================

    public function index(Request $request)
    {
        $project = $this->getActiveProject();
        $search = $request->input('search', '');
        $field = $request->input('field', 'all');

        $query = Patient::where('user_id', Auth::id())
            ->where('project_id', $project->id);

        if (!empty($search)) {
            if ($field === 'all') {
                $query->where(function($q) use ($search) {
                    $q->where('nom', 'LIKE', "%{$search}%")
                        ->orWhere('prenom', 'LIKE', "%{$search}%")
                        ->orWhere('diagnostic', 'LIKE', "%{$search}%")
                        ->orWhere('telephone', 'LIKE', "%{$search}%")
                        ->orWhere('patient_number', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhereExists(function($subQuery) use ($search) {
                            $subQuery->select('patient_id')
                                ->from('patient_field_values')
                                ->whereColumn('patient_field_values.patient_id', 'patients.id')
                                ->where('field_value', 'LIKE', "%{$search}%");
                        });
                });
            } else {
                $customField = $project->activeFields->where('field_name', $field)->first();
                if ($customField) {
                    $query->whereExists(function($subQuery) use ($search, $customField) {
                        $subQuery->select('patient_id')
                            ->from('patient_field_values')
                            ->whereColumn('patient_field_values.patient_id', 'patients.id')
                            ->where('project_field_id', $customField->id)
                            ->where('field_value', 'LIKE', "%{$search}%");
                    });
                } else {
                    $query->where($field, 'LIKE', "%{$search}%");
                }
            }
        }

        $patients = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('patients.index', compact('patients', 'project', 'search', 'field'));
    }

    public function advancedSearch(Request $request)
    {
        $project = $this->getActiveProject();
        $search = $request->get('search');
        $field = $request->get('field', 'all');
        $sexe = $request->get('sexe');
        $age_min = $request->get('age_min');
        $age_max = $request->get('age_max');
        $date_from = $request->get('date_from');
        $date_to = $request->get('date_to');

        $query = Patient::where('user_id', Auth::id())
            ->where('project_id', $project->id);

        if (!empty($search)) {
            if ($field === 'all') {
                $query->where(function($q) use ($search) {
                    $q->where('nom', 'LIKE', "%{$search}%")
                        ->orWhere('prenom', 'LIKE', "%{$search}%")
                        ->orWhere('diagnostic', 'LIKE', "%{$search}%")
                        ->orWhere('telephone', 'LIKE', "%{$search}%")
                        ->orWhere('patient_number', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhereExists(function($subQuery) use ($search) {
                            $subQuery->select('patient_id')
                                ->from('patient_field_values')
                                ->whereColumn('patient_field_values.patient_id', 'patients.id')
                                ->where('field_value', 'LIKE', "%{$search}%");
                        });
                });
            } else {
                $customField = $project->activeFields->where('field_name', $field)->first();
                if ($customField) {
                    $query->whereExists(function($subQuery) use ($search, $customField) {
                        $subQuery->select('patient_id')
                            ->from('patient_field_values')
                            ->whereColumn('patient_field_values.patient_id', 'patients.id')
                            ->where('project_field_id', $customField->id)
                            ->where('field_value', 'LIKE', "%{$search}%");
                    });
                } else {
                    $query->where($field, 'LIKE', "%{$search}%");
                }
            }
        }

        if ($sexe) $query->where('sexe', $sexe);
        if ($age_min) $query->where('age', '>=', $age_min);
        if ($age_max) $query->where('age', '<=', $age_max);
        if ($date_from) $query->whereDate('created_at', '>=', $date_from);
        if ($date_to) $query->whereDate('created_at', '<=', $date_to);

        $patients = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('patients.index', compact('patients', 'project', 'search', 'field'));
    }

    public function apiSearch(Request $request)
    {
        $project = $this->getActiveProject();
        $search = $request->get('q', '');

        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $patients = Patient::where('user_id', Auth::id())
            ->where('project_id', $project->id)
            ->where(function($query) use ($search) {
                $query->where('nom', 'LIKE', "%{$search}%")
                    ->orWhere('prenom', 'LIKE', "%{$search}%")
                    ->orWhere('diagnostic', 'LIKE', "%{$search}%")
                    ->orWhere('telephone', 'LIKE', "%{$search}%")
                    ->orWhere('patient_number', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->limit(10)
            ->get(['id', 'patient_number', 'nom', 'prenom', 'diagnostic']);

        $fieldValueIds = PatientFieldValue::where('field_value', 'LIKE', "%{$search}%")
            ->pluck('patient_id')
            ->toArray();

        if (!empty($fieldValueIds)) {
            $customPatients = Patient::where('user_id', Auth::id())
                ->where('project_id', $project->id)
                ->whereIn('id', $fieldValueIds)
                ->limit(10 - $patients->count())
                ->get(['id', 'patient_number', 'nom', 'prenom', 'diagnostic']);

            $patients = $patients->merge($customPatients);
        }

        return response()->json($patients);
    }


    // ============================================================
    // PUBLIC METHODS - CREATE / STORE
    // ============================================================

    public function create()
    {
        $project = $this->getActiveProject();
        $fields = $project->activeFields;

        return view('patients.create', compact('project', 'fields'));
    }

    public function store(Request $request)
    {
        try {
            $project = $this->getActiveProject();

            $customFieldsData = $request->input('fields', []);
            $finalCustomFields = [];

            foreach ($project->activeFields as $field) {
                $value = $customFieldsData[$field->id] ?? null;

                if ($field->field_type === 'multiselect') {
                    if (is_array($value)) {
                        $filtered = array_filter($value, function($v) {
                            return $v !== null && $v !== '' && $v !== false;
                        });
                        $finalCustomFields[$field->id] = array_values($filtered);
                    } else {
                        $finalCustomFields[$field->id] = [];
                    }
                } else {
                    $finalCustomFields[$field->id] = $value;
                }
            }

            $validationError = $this->validateCustomFields($project, $finalCustomFields);
            if ($validationError) {
                return back()->withErrors($validationError)->withInput();
            }

            $validated = $this->validatePatient($request);

            $patient = new Patient($validated);
            $patient->patient_number = Patient::generatePatientNumber();
            $patient->user_id = Auth::id();
            $patient->project_id = $project->id;
            $patient->save();

            foreach ($project->activeFields as $field) {
                $value = $finalCustomFields[$field->id] ?? null;

                if ($field->field_type === 'multiselect') {
                    $this->saveFieldValue($patient->id, $field->id, json_encode($value ?? []));
                } elseif ($field->field_type === 'checkbox_yesno') {
                    if ($value !== null && $value !== '') {
                        $this->saveFieldValue($patient->id, $field->id, $value);
                    } else {
                        $this->deleteFieldValue($patient->id, $field->id);
                    }
                } else {
                    if ($value !== null && $value !== '') {
                        $this->saveFieldValue($patient->id, $field->id, $value);
                    } else {
                        $this->deleteFieldValue($patient->id, $field->id);
                    }
                }
            }

            ActivityLog::log('patient_created', $patient, "Patient '{$patient->full_name}' ajouté au projet '{$project->name}'");

            return redirect()->route('patients.index')
                ->with('success', '✅ Patient ajouté avec succès. Numéro: ' . $patient->patient_number);

        } catch (\Exception $e) {
            \Log::error('ERREUR : ' . $e->getMessage());
            return back()->withErrors('❌ Erreur : ' . $e->getMessage())->withInput();
        }
    }


    // ============================================================
    // PUBLIC METHODS - SHOW / EDIT / UPDATE / DESTROY
    // ============================================================

    public function show(Patient $patient)
    {
        $this->authorizePatient($patient);
        $project = $patient->project;

        return view('patients.show', compact('patient', 'project'));
    }

    public function edit(Patient $patient)
    {
        $this->authorizePatient($patient);
        $project = $patient->project;
        $fields = $project->activeFields;

        return view('patients.edit', compact('patient', 'project', 'fields'));
    }

    public function update(Request $request, Patient $patient)
    {
        $this->authorizePatient($patient);
        $project = $patient->project;

        $customFieldsData = $request->input('fields', []);
        $finalCustomFields = [];

        foreach ($project->activeFields as $field) {
            $value = $customFieldsData[$field->id] ?? null;

            if ($field->field_type === 'multiselect') {
                if (is_array($value)) {
                    $filtered = array_filter($value, function($v) {
                        return $v !== null && $v !== '' && $v !== false;
                    });
                    $finalCustomFields[$field->id] = array_values($filtered);
                } else {
                    $finalCustomFields[$field->id] = [];
                }
            } else {
                $finalCustomFields[$field->id] = $value;
            }
        }

        $validationError = $this->validateCustomFields($project, $finalCustomFields);
        if ($validationError) {
            return back()->withErrors($validationError)->withInput();
        }

        $validated = $this->validatePatient($request);

        $oldData = $patient->toArray();
        $patient->update($validated);

        foreach ($project->activeFields as $field) {
            $value = $finalCustomFields[$field->id] ?? null;

            if ($field->field_type === 'multiselect') {
                $this->saveFieldValue($patient->id, $field->id, json_encode($value ?? []));
            } elseif ($field->field_type === 'checkbox_yesno') {
                if ($value !== null && $value !== '') {
                    $this->saveFieldValue($patient->id, $field->id, $value);
                } else {
                    $this->deleteFieldValue($patient->id, $field->id);
                }
            } else {
                if ($value !== null && $value !== '') {
                    $this->saveFieldValue($patient->id, $field->id, $value);
                } else {
                    $this->deleteFieldValue($patient->id, $field->id);
                }
            }
        }

        ActivityLog::log('patient_updated', $patient, "Patient '{$patient->full_name}' modifié", [
            'old' => $oldData,
            'new' => $patient->toArray()
        ]);

        return redirect()->route('patients.index')
            ->with('success', 'Patient modifié avec succès.');
    }

    public function destroy(Patient $patient)
    {
        $this->authorizePatient($patient);

        $name = $patient->full_name;
        $patient->delete();

        ActivityLog::log('patient_deleted', null, "Patient '{$name}' supprimé");

        return redirect()->route('patients.index')
            ->with('success', 'Patient supprimé avec succès.');
    }


    // ============================================================
    // PUBLIC METHODS - EXPORT / IMPORT
    // ============================================================

    public function export()
    {
        $project = $this->getActiveProject();

        $patients = Patient::where('user_id', Auth::id())
            ->where('project_id', $project->id)
            ->get();

        if ($patients->isEmpty()) {
            return redirect()->back()->with('error', 'Aucun patient à exporter.');
        }

        $spreadsheet = $this->generateExcelExport($patients, $project);
        $writer = new Xlsx($spreadsheet);

        ActivityLog::log('export_excel', null, "Export Excel du projet '{$project->name}' - " . count($patients) . " patients");

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="patients_' . $project->project_key . '_' . date('Y-m-d') . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');

        $writer->save('php://output');
        exit();
    }

    public function exportTemplate()
    {
        $project = $this->getActiveProject();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = ['nom', 'prenom', 'sexe'];

        foreach ($project->activeFields as $field) {
            $headers[] = $field->field_name;
        }

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $sheet->getStyle($col . '1')->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('e9ecef');
            $col++;
        }

        $examples = [
            ['nom' => 'Dupont', 'prenom' => 'Marie', 'sexe' => 'Femme'],
            ['nom' => 'Martin', 'prenom' => 'Jean', 'sexe' => 'Homme'],
            ['nom' => 'Bernard', 'prenom' => 'Sophie', 'sexe' => 'Femme'],
        ];

        $row = 2;
        foreach ($examples as $example) {
            $col = 'A';
            $sheet->setCellValue($col++ . $row, $example['nom']);
            $sheet->setCellValue($col++ . $row, $example['prenom']);
            $sheet->setCellValue($col++ . $row, $example['sexe']);

            foreach ($project->activeFields as $field) {
                $sheet->setCellValue($col++ . $row, $this->getExampleValue($field));
            }

            $lastCol = chr(ord('A') + count($headers) - 1);
            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setItalic(true);
            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('f8f9fa');
            $row++;
        }

        $sheet->setCellValue('A' . $row, '👉 Supprimez les lignes d\'exemple et remplacez-les par vos données');
        $lastCol = chr(ord('A') + count($headers) - 1);
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="modele_importation_' . date('Y-m-d') . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');

        $writer->save('php://output');
        exit();
    }

    public function exportSql()
    {
        $project = $this->getActiveProject();

        $patients = Patient::where('user_id', Auth::id())
            ->where('project_id', $project->id)
            ->get();

        if ($patients->isEmpty()) {
            return redirect()->back()->with('error', 'Aucun patient à sauvegarder.');
        }

        $sql = "-- ===========================================\n";
        $sql .= "-- SAUVEGARDE DES PATIENTS\n";
        $sql .= "-- Projet : " . $project->name . " (" . $project->project_key . ")\n";
        $sql .= "-- Date : " . now()->format('d/m/Y H:i:s') . "\n";
        $sql .= "-- Utilisateur : " . Auth::user()->name . "\n";
        $sql .= "-- ===========================================\n\n";

        $sql .= "INSERT INTO patients (patient_number, nom, prenom, age, sexe, telephone, email, adresse, diagnostic, traitement, observation, user_id, project_id, created_at, updated_at) VALUES\n";

        foreach ($patients as $index => $patient) {
            $sql .= "(";
            $sql .= "'" . addslashes($patient->patient_number) . "', ";
            $sql .= "'" . addslashes($patient->nom) . "', ";
            $sql .= "'" . addslashes($patient->prenom) . "', ";
            $sql .= $patient->age . ", ";
            $sql .= "'" . addslashes($patient->sexe) . "', ";
            $sql .= "'" . addslashes($patient->telephone) . "', ";
            $sql .= "'" . addslashes($patient->email) . "', ";
            $sql .= "'" . addslashes($patient->adresse) . "', ";
            $sql .= "'" . addslashes($patient->diagnostic) . "', ";
            $sql .= "'" . addslashes($patient->traitement) . "', ";
            $sql .= "'" . addslashes($patient->observation) . "', ";
            $sql .= $patient->user_id . ", ";
            $sql .= $patient->project_id . ", ";
            $sql .= "'" . $patient->created_at . "', ";
            $sql .= "'" . $patient->updated_at . "'";
            $sql .= ")";

            if ($index < count($patients) - 1) {
                $sql .= ",\n";
            } else {
                $sql .= ";\n";
            }
        }

        $sql .= "\n-- ===========================================\n";
        $sql .= "-- FIN DE LA SAUVEGARDE\n";
        $sql .= "-- ===========================================\n";

        ActivityLog::log('export_sql', null, "Export SQL du projet '{$project->name}' - " . count($patients) . " patients");

        return response($sql)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="sauvegarde_' . $project->project_key . '_' . date('Y-m-d') . '.sql"');
    }

    public function import(Request $request)
    {
        $project = $this->getActiveProject();

        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls'
        ]);

        try {
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();
            $success = 0;
            $errors = [];

            \Log::info('=== DEBUT IMPORTATION ===');
            \Log::info('Fichier: ' . $file->getClientOriginalName());

            if (in_array($extension, ['xlsx', 'xls'])) {
                $spreadsheet = IOFactory::load($file->getPathname());
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray();

                $headers = array_shift($rows);
                $headers = array_map('trim', $headers);
                $headers = array_map('strtolower', $headers);

                $nomIndex = array_search('nom', $headers);
                $prenomIndex = array_search('prenom', $headers);
                $sexeIndex = array_search('sexe', $headers);

                if ($nomIndex === false || $prenomIndex === false || $sexeIndex === false) {
                    return redirect()->back()->with('error', '❌ Les colonnes obligatoires (nom, prenom, sexe) sont manquantes.');
                }

                $customFieldIndices = [];
                foreach ($project->activeFields as $field) {
                    $index = $this->findColumnIndex($headers, $field->field_name);
                    if ($index !== false) {
                        $customFieldIndices[$field->id] = $index;
                    }
                }

                $rows = array_filter($rows, function($row) {
                    return !empty(array_filter($row));
                });

                foreach ($rows as $index => $row) {
                    try {
                        $nom = trim($row[$nomIndex] ?? '');
                        $prenom = trim($row[$prenomIndex] ?? '');
                        $sexe = trim($row[$sexeIndex] ?? '');

                        if (empty($nom) || empty($prenom)) {
                            $errors[] = "Ligne " . ($index + 2) . ": Nom et prénom sont obligatoires.";
                            continue;
                        }

                        if (!in_array($sexe, ['Homme', 'Femme'])) {
                            $errors[] = "Ligne " . ($index + 2) . ": Sexe invalide. Utilisez 'Homme' ou 'Femme'.";
                            continue;
                        }

                        $patient = new Patient();
                        $patient->patient_number = Patient::generatePatientNumber();
                        $patient->nom = $nom;
                        $patient->prenom = $prenom;
                        $patient->sexe = $sexe;

                        $ageIndex = array_search('age', $headers);
                        if ($ageIndex !== false && isset($row[$ageIndex])) {
                            $patient->age = !empty($row[$ageIndex]) ? $row[$ageIndex] : null;
                        }

                        $telephoneIndex = array_search('telephone', $headers);
                        if ($telephoneIndex !== false && isset($row[$telephoneIndex])) {
                            $patient->telephone = $row[$telephoneIndex] ?? null;
                        }

                        $emailIndex = array_search('email', $headers);
                        if ($emailIndex !== false && isset($row[$emailIndex])) {
                            $patient->email = $row[$emailIndex] ?? null;
                        }

                        $adresseIndex = array_search('adresse', $headers);
                        if ($adresseIndex !== false && isset($row[$adresseIndex])) {
                            $patient->adresse = $row[$adresseIndex] ?? null;
                        }

                        $diagnosticIndex = array_search('diagnostic', $headers);
                        if ($diagnosticIndex !== false && isset($row[$diagnosticIndex])) {
                            $patient->diagnostic = $row[$diagnosticIndex] ?? null;
                        }

                        $traitementIndex = array_search('traitement', $headers);
                        if ($traitementIndex !== false && isset($row[$traitementIndex])) {
                            $patient->traitement = $row[$traitementIndex] ?? null;
                        }

                        $observationIndex = array_search('observation', $headers);
                        if ($observationIndex !== false && isset($row[$observationIndex])) {
                            $patient->observation = $row[$observationIndex] ?? null;
                        }

                        $birthDateIndex = array_search('birth_date', $headers);
                        if ($birthDateIndex !== false && isset($row[$birthDateIndex])) {
                            $patient->birth_date = $row[$birthDateIndex] ?? null;
                        }

                        $patient->user_id = Auth::id();
                        $patient->project_id = $project->id;
                        $patient->save();

                        foreach ($customFieldIndices as $fieldId => $fieldIndex) {
                            if (isset($row[$fieldIndex])) {
                                $value = trim($row[$fieldIndex]);
                                if (!empty($value)) {
                                    PatientFieldValue::create([
                                        'patient_id' => $patient->id,
                                        'project_field_id' => $fieldId,
                                        'field_value' => $value,
                                    ]);
                                }
                            }
                        }

                        $success++;
                    } catch (\Exception $e) {
                        $errors[] = "Ligne " . ($index + 2) . ": " . $e->getMessage();
                    }
                }
            } else {
                // CSV IMPORT
                $handle = fopen($file->getPathname(), 'r');
                $headers = fgetcsv($handle, 1000, ',');
                $headers = array_map('trim', $headers);
                $headers = array_map('strtolower', $headers);

                $nomIndex = array_search('nom', $headers);
                $prenomIndex = array_search('prenom', $headers);
                $sexeIndex = array_search('sexe', $headers);

                if ($nomIndex === false || $prenomIndex === false || $sexeIndex === false) {
                    fclose($handle);
                    return redirect()->back()->with('error', '❌ Les colonnes obligatoires (nom, prenom, sexe) sont manquantes.');
                }

                $customFieldIndices = [];
                foreach ($project->activeFields as $field) {
                    $index = $this->findColumnIndex($headers, $field->field_name);
                    if ($index !== false) {
                        $customFieldIndices[$field->id] = $index;
                    }
                }

                $rowIndex = 2;
                while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                    try {
                        $nom = trim($data[$nomIndex] ?? '');
                        $prenom = trim($data[$prenomIndex] ?? '');
                        $sexe = trim($data[$sexeIndex] ?? '');

                        if (empty($nom) || empty($prenom)) {
                            $errors[] = "Ligne " . $rowIndex . ": Nom et prénom sont obligatoires.";
                            $rowIndex++;
                            continue;
                        }

                        if (!in_array($sexe, ['Homme', 'Femme'])) {
                            $errors[] = "Ligne " . $rowIndex . ": Sexe invalide. Utilisez 'Homme' ou 'Femme'.";
                            $rowIndex++;
                            continue;
                        }

                        $patient = new Patient();
                        $patient->patient_number = Patient::generatePatientNumber();
                        $patient->nom = $nom;
                        $patient->prenom = $prenom;
                        $patient->sexe = $sexe;

                        $ageIndex = array_search('age', $headers);
                        if ($ageIndex !== false && isset($data[$ageIndex])) {
                            $patient->age = !empty($data[$ageIndex]) ? $data[$ageIndex] : null;
                        }

                        $telephoneIndex = array_search('telephone', $headers);
                        if ($telephoneIndex !== false && isset($data[$telephoneIndex])) {
                            $patient->telephone = $data[$telephoneIndex] ?? null;
                        }

                        $emailIndex = array_search('email', $headers);
                        if ($emailIndex !== false && isset($data[$emailIndex])) {
                            $patient->email = $data[$emailIndex] ?? null;
                        }

                        $adresseIndex = array_search('adresse', $headers);
                        if ($adresseIndex !== false && isset($data[$adresseIndex])) {
                            $patient->adresse = $data[$adresseIndex] ?? null;
                        }

                        $diagnosticIndex = array_search('diagnostic', $headers);
                        if ($diagnosticIndex !== false && isset($data[$diagnosticIndex])) {
                            $patient->diagnostic = $data[$diagnosticIndex] ?? null;
                        }

                        $traitementIndex = array_search('traitement', $headers);
                        if ($traitementIndex !== false && isset($data[$traitementIndex])) {
                            $patient->traitement = $data[$traitementIndex] ?? null;
                        }

                        $observationIndex = array_search('observation', $headers);
                        if ($observationIndex !== false && isset($data[$observationIndex])) {
                            $patient->observation = $data[$observationIndex] ?? null;
                        }

                        $birthDateIndex = array_search('birth_date', $headers);
                        if ($birthDateIndex !== false && isset($data[$birthDateIndex])) {
                            $patient->birth_date = $data[$birthDateIndex] ?? null;
                        }

                        $patient->user_id = Auth::id();
                        $patient->project_id = $project->id;
                        $patient->save();

                        foreach ($customFieldIndices as $fieldId => $fieldIndex) {
                            if (isset($data[$fieldIndex])) {
                                $value = trim($data[$fieldIndex]);
                                if (!empty($value)) {
                                    PatientFieldValue::create([
                                        'patient_id' => $patient->id,
                                        'project_field_id' => $fieldId,
                                        'field_value' => $value,
                                    ]);
                                }
                            }
                        }

                        $success++;
                    } catch (\Exception $e) {
                        $errors[] = "Ligne " . $rowIndex . ": " . $e->getMessage();
                    }
                    $rowIndex++;
                }
                fclose($handle);
            }

            ActivityLog::log('import_excel', null, "Import Excel du projet '{$project->name}' - $success patients importés");

            $message = "✅ Importation réussie !<br>📊 <strong>$success</strong> patients ajoutés avec succès.";
            if (!empty($errors)) {
                $message .= "<br><br>⚠️ <strong>Erreurs :</strong><br>" . implode('<br>', $errors);
                return redirect()->back()->with('warning', $message);
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('IMPORT EXCEPTION: ' . $e->getMessage());
            return redirect()->back()->with('error', '❌ Erreur lors de l\'importation: ' . $e->getMessage());
        }
    }
}