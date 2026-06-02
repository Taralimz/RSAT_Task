<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Project::class);

        $projects = Project::with('creator')
            ->withCount('tasks')
            ->latest()
            ->paginate(12);

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $this->authorize('create', Project::class);
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Project::class);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'status'      => 'required|in:ACTIVE,COMPLETED,ON_HOLD',
        ]);

        Project::create(array_merge($validated, ['created_by' => auth()->id()]));

        return redirect()->route('projects.index')->with('success', __('messages.project_created'));
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load(['tasks.assignees', 'creator']);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'status'      => 'required|in:ACTIVE,COMPLETED,ON_HOLD',
        ]);

        $project->update($validated);

        return redirect()->route('projects.show', $project)->with('success', __('messages.project_updated'));
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $project->delete();

        return redirect()->route('projects.index')->with('success', __('messages.project_deleted'));
    }
}
