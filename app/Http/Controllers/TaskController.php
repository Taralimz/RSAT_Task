<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\TaskAttachment;

class TaskController extends Controller
{
    public function index(Project $project, \Illuminate\Http\Request $request)
    {
        $this->authorize('view', $project);
        $tasks = $project->tasks()->with('assignees')->orderBy('task_order')->get();
        $tasksByStatus = $tasks->groupBy('status');
        $columns = ['TO_DO', 'DOING', 'WAITING', 'DONE'];
        $view = $request->get('view', 'list'); // 'list' or 'kanban'
        return view('tasks.index', compact('project', 'tasks', 'tasksByStatus', 'columns', 'view'));
    }

    public function create(Project $project)
    {
        $this->authorize('create', Task::class);
        $users = User::orderBy('name')->get();
        return view('tasks.create', compact('project', 'users'));
    }

    public function store(Request $request, Project $project)
    {
        $this->authorize('create', Task::class);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:LOW,MEDIUM,HIGH,URGENT',
            'status'      => 'required|in:TO_DO,DOING,WAITING,DONE',
            'start_date'  => 'nullable|date',
            'due_date'    => 'nullable|date',
            'reviewed_by' => 'nullable|exists:users,id',
            'assignees'   => 'nullable|array',
            'assignees.*' => 'exists:users,id',
        ]);

        $maxOrder = $project->tasks()->where('status', $validated['status'])->max('task_order') ?? 0;

        $task = Task::create(array_merge($validated, [
            'project_id' => $project->id,
            'created_by' => auth()->id(),
            'task_order' => $maxOrder + 1,
        ]));

        if (! empty($validated['assignees'])) {
            $task->assignees()->sync($validated['assignees']);
            foreach (User::whereIn('id', $validated['assignees'])->get() as $user) {
                $user->notify(new TaskAssignedNotification($task));
            }
        }

        ActivityLog::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'action'  => 'created',
            'changes' => ['title' => $task->title],
        ]);

        return redirect()->route('projects.tasks.show', [$project, $task])
            ->with('success', __('messages.task_created'));
    }

    public function show(Project $project, Task $task)
    {
        $this->authorize('view', $task);
        $task->load(['assignees', 'checklists', 'comments.user', 'attachments.uploader', 'activityLogs.user', 'creator', 'reviewer']);
        return view('tasks.show', compact('project', 'task'));
    }

    public function edit(Project $project, Task $task)
    {
        $this->authorize('update', $task);
        $users = User::orderBy('name')->get();
        return view('tasks.edit', compact('project', 'task', 'users'));
    }

    public function update(Request $request, Project $project, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:LOW,MEDIUM,HIGH,URGENT',
            'status'      => 'required|in:TO_DO,DOING,WAITING,DONE',
            'start_date'  => 'nullable|date',
            'due_date'    => 'nullable|date',
            'reviewed_by' => 'nullable|exists:users,id',
            'assignees'   => 'nullable|array',
            'assignees.*' => 'exists:users,id',
        ]);

        $old = $task->only(['title', 'status', 'priority', 'due_date']);
        $task->update($validated);

        if (isset($validated['assignees'])) {
            $task->assignees()->sync($validated['assignees']);
        }

        ActivityLog::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'action'  => 'updated',
            'changes' => ['before' => $old, 'after' => $task->only(['title', 'status', 'priority', 'due_date'])],
        ]);

        return redirect()->route('projects.tasks.show', [$project, $task])
            ->with('success', __('messages.task_updated'));
    }

    public function destroy(Project $project, Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();

        return redirect()->route('projects.tasks.index', $project)
            ->with('success', __('messages.task_deleted'));
    }

    public function updateStatus(Request $request, Project $project, Task $task)
    {
        $this->authorize('updateStatus', $task);

        $validated = $request->validate(['status' => 'required|in:TO_DO,DOING,WAITING,DONE']);

        $old = $task->status;
        $task->update($validated);

        ActivityLog::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'action'  => 'status_changed',
            'changes' => ['from' => $old, 'to' => $task->status],
        ]);

        return back()->with('success', __('messages.status_updated'));
    }

    public function storeAttachment(Request $request, Project $project, Task $task)
    {
        $this->authorize('update', $task);

        $request->validate(['file' => 'required|file|max:10240']);

        $path = $request->file('file')->store('attachments', 'local');
        $task->attachments()->create([
            'file_path'   => $path,
            'file_name'   => $request->file('file')->getClientOriginalName(),
            'uploaded_by' => auth()->id(),
        ]);

        return back()->with('success', __('messages.attachment_uploaded'));
    }

    public function storeComment(Request $request, Project $project, Task $task)
    {
        $this->authorize('view', $task);

        $request->validate(['comment_text' => 'required|string|max:2000']);

        $task->comments()->create([
            'user_id'      => auth()->id(),
            'comment_text' => $request->comment_text,
        ]);

        return back()->with('success', __('messages.comment_added'));
    }

    public function storeChecklist(Request $request, Project $project, Task $task)
    {
        $this->authorize('update', $task);

        $request->validate(['item_text' => 'required|string|max:500']);

        $task->checklists()->create(['item_text' => $request->item_text]);

        return back();
    }

    public function downloadAttachment(Project $project, Task $task, TaskAttachment $attachment)
    {
        $this->authorize('view', $task);
        abort_unless(Storage::disk('local')->exists($attachment->file_path), 404);
        return Storage::disk('local')->download($attachment->file_path, $attachment->file_name);
    }

    public function destroyAttachment(Project $project, Task $task, TaskAttachment $attachment)
    {
        $this->authorize('update', $task);
        Storage::disk('local')->delete($attachment->file_path);
        $attachment->delete();
        return back()->with('success', 'ลบไฟล์แนบแล้ว');
    }

    public function toggleChecklist(Project $project, Task $task, $checklistId)
    {
        $this->authorize('update', $task);

        $item = $task->checklists()->findOrFail($checklistId);
        $item->update(['is_done' => ! $item->is_done]);

        return response()->json(['is_done' => $item->is_done]);
    }
}
