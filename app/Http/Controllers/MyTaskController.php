<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyTaskController extends Controller
{
    public function index(Request $request)
    {
        $view = $request->get('view', 'kanban');

        $query = auth()->user()->assignedTasks()
            ->with(['project', 'assignees'])
            ->orderByRaw("CASE status WHEN 'DOING' THEN 1 WHEN 'WAITING' THEN 2 WHEN 'TO_DO' THEN 3 ELSE 4 END")
            ->orderBy('due_date');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($view === 'kanban') {
            $tasks = $query->get();
            $tasksByStatus = $tasks->groupBy('status');
            $columns = ['TO_DO', 'DOING', 'WAITING', 'DONE'];
            return view('my-tasks.index', compact('tasks', 'tasksByStatus', 'columns', 'view'));
        }

        $tasks = $query->paginate(15)->withQueryString();
        $tasksByStatus = collect();
        $columns = [];
        return view('my-tasks.index', compact('tasks', 'tasksByStatus', 'columns', 'view'));
    }
}
