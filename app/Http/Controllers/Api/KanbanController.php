<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class KanbanController extends Controller
{
    public function updateOrder(Request $request)
    {
        $validated = $request->validate([
            'tasks'          => 'required|array',
            'tasks.*.id'     => 'required|exists:tasks,id',
            'tasks.*.status' => 'required|in:TO_DO,DOING,WAITING,DONE',
            'tasks.*.order'  => 'required|integer|min:0',
        ]);

        foreach ($validated['tasks'] as $item) {
            Task::where('id', $item['id'])->update([
                'status'     => $item['status'],
                'task_order' => $item['order'],
            ]);
        }

        return response()->json(['ok' => true]);
    }

    public function board(Request $request, $projectId)
    {
        $tasks = Task::with('assignees')
            ->where('project_id', $projectId)
            ->orderBy('task_order')
            ->get()
            ->groupBy('status');

        return response()->json($tasks);
    }
}
