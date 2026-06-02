<?php

namespace App\Http\Controllers;

use App\Models\Project;

class KanbanController extends Controller
{
    public function index(Project $project)
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()
            ->with('assignees')
            ->orderBy('task_order')
            ->get()
            ->groupBy('status');

        $columns = ['TO_DO', 'DOING', 'WAITING', 'DONE'];

        return view('kanban.index', compact('project', 'tasks', 'columns'));
    }
}
