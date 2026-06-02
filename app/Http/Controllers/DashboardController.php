<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Stats cards
        $stats = [
            'projects_active'   => Project::where('status', 'ACTIVE')->count(),
            'projects_total'    => Project::count(),
            'tasks_my_open'     => $user->assignedTasks()->whereIn('status', ['TO_DO','DOING','WAITING'])->count(),
            'tasks_overdue'     => $user->assignedTasks()
                                        ->whereNotNull('due_date')
                                        ->where('due_date', '<', today())
                                        ->where('status', '!=', 'DONE')
                                        ->count(),
            'tasks_done_week'   => $user->assignedTasks()
                                        ->where('status', 'DONE')
                                        ->where('updated_at', '>=', now()->subDays(7))
                                        ->count(),
        ];

        if ($user->isManager()) {
            $stats['users_total'] = User::count();
            $stats['tasks_all_open'] = Task::whereIn('status', ['TO_DO','DOING','WAITING'])->count();
        }

        // My urgent/overdue tasks (top 5)
        $myTasks = $user->assignedTasks()
            ->with('project')
            ->whereIn('status', ['TO_DO','DOING','WAITING'])
            ->orderByRaw("CASE priority WHEN 'URGENT' THEN 1 WHEN 'HIGH' THEN 2 WHEN 'MEDIUM' THEN 3 ELSE 4 END")
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        // Recent activity (last 8 logs across all tasks user can see)
        $activityQuery = ActivityLog::with(['user', 'task.project'])
            ->latest()
            ->limit(8);

        if ($user->isStaff()) {
            $taskIds = $user->assignedTasks()->pluck('id');
            $activityQuery->whereIn('task_id', $taskIds);
        }

        $recentActivity = $activityQuery->get();

        // Task status breakdown (my tasks)
        $breakdown = $user->assignedTasks()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Active projects (manager sees all, staff sees own)
        $projects = Project::where('status', 'ACTIVE')
            ->withCount(['tasks', 'tasks as done_count' => fn($q) => $q->where('status', 'DONE')])
            ->latest()
            ->limit(4)
            ->get();

        return view('dashboard', compact('stats', 'myTasks', 'recentActivity', 'breakdown', 'projects'));
    }
}
