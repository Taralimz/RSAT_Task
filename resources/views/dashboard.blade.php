@extends('layouts.app')
@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')

{{-- Stats row --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    {{-- Active Projects --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Active Projects</p>
        <p class="text-3xl font-bold text-indigo-600">{{ $stats['projects_active'] }}</p>
        <p class="text-xs text-gray-400 mt-1">of {{ $stats['projects_total'] }} total</p>
    </div>

    {{-- My Open Tasks --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">My Open Tasks</p>
        <p class="text-3xl font-bold text-blue-600">{{ $stats['tasks_my_open'] }}</p>
        <p class="text-xs text-gray-400 mt-1">assigned to me</p>
    </div>

    {{-- Overdue --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Overdue</p>
        <p class="text-3xl font-bold {{ $stats['tasks_overdue'] > 0 ? 'text-red-600' : 'text-gray-400' }}">
            {{ $stats['tasks_overdue'] }}
        </p>
        <p class="text-xs text-gray-400 mt-1">past due date</p>
    </div>

    {{-- Done this week --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Done This Week</p>
        <p class="text-3xl font-bold text-green-600">{{ $stats['tasks_done_week'] }}</p>
        <p class="text-xs text-gray-400 mt-1">completed ≤ 7 days</p>
    </div>

</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Left: My Tasks + Active Projects --}}
    <div class="xl:col-span-2 space-y-5">

        {{-- My Priority Tasks --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <h3 class="font-semibold text-sm">My Priority Tasks</h3>
                <a href="{{ route('my-tasks.index') }}" class="text-xs text-indigo-600 hover:underline">View all →</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-700">
                @forelse($myTasks as $task)
                    <a href="{{ route('projects.tasks.show', [$task->project, $task]) }}"
                       class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                        {{-- Status dot --}}
                        <span class="w-2 h-2 rounded-full shrink-0
                            {{ $task->is_overdue                       ? 'bg-red-500' : '' }}
                            {{ !$task->is_overdue && $task->status==='DOING'   ? 'bg-blue-500' : '' }}
                            {{ !$task->is_overdue && $task->status==='WAITING' ? 'bg-yellow-500' : '' }}
                            {{ !$task->is_overdue && $task->status==='TO_DO'   ? 'bg-gray-400' : '' }}"></span>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate">{{ $task->title }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ $task->project->name }}</p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if($task->is_overdue)
                                <span class="text-xs font-semibold text-red-600 bg-red-50 dark:bg-red-900/30 px-1.5 py-0.5 rounded">OVERDUE</span>
                            @elseif($task->due_date)
                                <span class="text-xs text-gray-400">{{ $task->due_date->format('d M') }}</span>
                            @endif
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                {{ $task->priority==='URGENT' ? 'bg-red-100 text-red-700' : '' }}
                                {{ $task->priority==='HIGH'   ? 'bg-orange-100 text-orange-700' : '' }}
                                {{ $task->priority==='MEDIUM' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $task->priority==='LOW'    ? 'bg-gray-100 text-gray-500' : '' }}">
                                {{ $task->priority }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-gray-400">🎉 No pending tasks</div>
                @endforelse
            </div>
        </div>

        {{-- Active Projects progress --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <h3 class="font-semibold text-sm">Active Projects</h3>
                <a href="{{ route('projects.index') }}" class="text-xs text-indigo-600 hover:underline">View all →</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-700">
                @forelse($projects as $project)
                    @php
                        $pct = $project->tasks_count > 0
                            ? round($project->done_count / $project->tasks_count * 100)
                            : 0;
                    @endphp
                    <div class="px-5 py-3">
                        <div class="flex items-center justify-between mb-1.5">
                            <a href="{{ route('projects.show', $project) }}"
                               class="text-sm font-medium hover:text-indigo-600 truncate">{{ $project->name }}</a>
                            <span class="text-xs text-gray-400 shrink-0 ml-2">{{ $project->done_count }}/{{ $project->tasks_count }} done</span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full transition-all
                                {{ $pct >= 100 ? 'bg-green-500' : ($pct >= 50 ? 'bg-blue-500' : 'bg-indigo-400') }}"
                                 style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-gray-400">No active projects</div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Right: Task breakdown + Activity --}}
    <div class="space-y-5">

        {{-- Task status breakdown --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="font-semibold text-sm mb-4">My Task Status</h3>
            @php
                $statuses = [
                    'TO_DO'   => ['label'=>'To Do',   'color'=>'bg-gray-400'],
                    'DOING'   => ['label'=>'Doing',   'color'=>'bg-blue-500'],
                    'WAITING' => ['label'=>'Waiting', 'color'=>'bg-yellow-500'],
                    'DONE'    => ['label'=>'Done',    'color'=>'bg-green-500'],
                ];
                $total = array_sum($breakdown) ?: 1;
            @endphp
            <div class="space-y-2.5">
                @foreach($statuses as $key => $meta)
                    @php $count = $breakdown[$key] ?? 0; $pct = round($count/$total*100); @endphp
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-600 dark:text-gray-400">{{ $meta['label'] }}</span>
                            <span class="font-semibold">{{ $count }}</span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-1.5">
                            <div class="{{ $meta['color'] }} h-1.5 rounded-full" style="width:{{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Activity --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <h3 class="font-semibold text-sm">Recent Activity</h3>
            </div>
            <div class="px-5 py-3 space-y-3 max-h-72 overflow-y-auto">
                @forelse($recentActivity as $log)
                    <div class="flex gap-2.5">
                        <div class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-xs font-bold text-indigo-600 shrink-0 mt-0.5">
                            {{ strtoupper(substr($log->user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs leading-snug">
                                <span class="font-medium">{{ $log->user->name }}</span>
                                <span class="text-gray-500"> {{ $log->action }} </span>
                                @if($log->task)
                                    <a href="{{ route('projects.tasks.show', [$log->task->project_id, $log->task]) }}"
                                       class="text-indigo-600 hover:underline truncate">{{ $log->task->title }}</a>
                                @endif
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 py-4 text-center">No recent activity</p>
                @endforelse
            </div>
        </div>

        @if(auth()->user()->isManager())
        {{-- Manager quick stats --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="font-semibold text-sm mb-3">Team Overview</h3>
            <div class="grid grid-cols-2 gap-3">
                <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <p class="text-2xl font-bold text-indigo-600">{{ $stats['users_total'] }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Members</p>
                </div>
                <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['tasks_all_open'] }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Open Tasks</p>
                </div>
            </div>
            <a href="{{ route('users.index') }}"
               class="mt-3 block text-center text-xs text-indigo-600 hover:underline">Manage Users →</a>
        </div>
        @endif

    </div>
</div>
@endsection
