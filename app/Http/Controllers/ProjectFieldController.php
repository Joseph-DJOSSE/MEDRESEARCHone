<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectField;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectFieldController extends Controller
{
    public function index(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        $fields = $project->fields()->orderBy('field_order')->get();

        return view('project-fields.index', compact('project', 'fields'));
    }

    public function create(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        $fieldTypes = ProjectField::getFieldTypes();

        return view('project-fields.create', compact('project', 'fieldTypes'));
    }

    public function store(Request $request, Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'field_name' => 'required|string|max:255',
            'field_type' => 'required|in:' . implode(',', array_keys(ProjectField::getFieldTypes())),
            'field_options' => 'nullable|string',
            'is_required' => 'nullable|boolean',
            'field_order' => 'nullable|integer',
            'placeholder' => 'nullable|string',
            'help_text' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $field = new ProjectField($validated);
        $field->project_id = $project->id;
        $field->is_required = $request->has('is_required');
        $field->is_active = $request->has('is_active') ? true : true;

        // Traiter les options pour select et multiselect
        if (in_array($request->field_type, ['select', 'multiselect']) && $request->field_options) {
            $options = explode("\n", $request->field_options);
            $options = array_map('trim', $options);
            $options = array_filter($options);
            $field->field_options = json_encode(array_values($options));
        } else {
            $field->field_options = null;
        }

        if (!$field->field_order) {
            $field->field_order = ($project->fields()->max('field_order') ?? 0) + 1;
        }

        $field->save();

        ActivityLog::log('field_created', $field, "Champ '{$field->field_name}' ajouté au projet '{$project->name}'");

        return redirect()->route('fields.index', $project)
            ->with('success', 'Champ "' . $field->field_name . '" ajouté avec succès.');
    }

    public function edit(ProjectField $field)
    {
        $project = $field->project;
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        $fieldTypes = ProjectField::getFieldTypes();

        return view('project-fields.edit', compact('project', 'field', 'fieldTypes'));
    }

    public function update(Request $request, ProjectField $field)
    {
        $project = $field->project;
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'field_name' => 'required|string|max:255',
            'field_type' => 'required|in:' . implode(',', array_keys(ProjectField::getFieldTypes())),
            'field_options' => 'nullable|string',
            'is_required' => 'nullable|boolean',
            'field_order' => 'nullable|integer',
            'placeholder' => 'nullable|string',
            'help_text' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $field->fill($validated);
        $field->is_required = $request->has('is_required');
        $field->is_active = $request->has('is_active') ? true : false;

        // Traiter les options pour select et multiselect
        if (in_array($request->field_type, ['select', 'multiselect']) && $request->field_options) {
            $options = explode("\n", $request->field_options);
            $options = array_map('trim', $options);
            $options = array_filter($options);
            $field->field_options = json_encode(array_values($options));
        } else {
            $field->field_options = null;
        }

        $field->save();

        ActivityLog::log('field_updated', $field, "Champ '{$field->field_name}' modifié");

        return redirect()->route('fields.index', $project)
            ->with('success', 'Champ "' . $field->field_name . '" mis à jour avec succès.');
    }

    public function destroy(ProjectField $field)
    {
        $project = $field->project;
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $name = $field->field_name;
        $field->delete();

        ActivityLog::log('field_deleted', null, "Champ '{$name}' supprimé du projet '{$project->name}'");

        return redirect()->route('fields.index', $project)
            ->with('success', 'Champ supprimé avec succès.');
    }
}