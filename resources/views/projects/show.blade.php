@extends('layouts.app')
@section('title', $project->name)
@section('header', $project->name)

@section('content')
<div class="flex gap-3 mb-6">
    <a href="{{ route('kanban.index', $project) }}"
       class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Kanban Board</a>
    @can('create', App\Models\Task::class)
        <a href="{{ route('projects.tasks.create', $project) }}"
           class="px-4 py-2 border border-indigo-600 text-indigo-600 hover:bg-indigo-50 dark:hover:bg-gray-700 text-sm font-medium rounded-lg">{{ __('tasks.new') }}</a>
    @endcan
    @can('update', $project)
        <a href="{{ route('projects.edit', $project) }}"
           class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">{{ __('common.edit') }}</a>
    @endcan
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- Project info --}}
    <div class="xl:col-span-1 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 space-y-4">
        <div>
            <span class="text-xs font-medium text-gray-400 uppercase">{{ __('projects.status') }}</span>
            <p class="mt-1 font-semibold">{{ $project->status }}</p>
        </div>
        @if($project->description)
        <div>
            <span class="text-xs font-medium text-gray-400 uppercase">{{ __('projects.description') }}</span>
            <p class="mt-1 text-sm">{{ $project->description }}</p>
        </div>
        @endif
        <div class="grid grid-cols-2 gap-4">
            <div>
                <span class="text-xs font-medium text-gray-400 uppercase">{{ __('projects.start_date') }}</span>
                <p class="mt-1 text-sm">{{ $project->start_date?->format('d M Y') ?? '—' }}</p>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-400 uppercase">{{ __('projects.end_date') }}</span>
                <p class="mt-1 text-sm">{{ $project->end_date?->format('d M Y') ?? '—' }}</p>
            </div>
        </div>
        <div>
            <span class="text-xs font-medium text-gray-400 uppercase">{{ __('projects.created_by') }}</span>
            <p class="mt-1 text-sm">{{ $project->creator->name }}</p>
        </div>
    </div>

    {{-- Tasks list --}}
    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <h3 class="font-semibold mb-4">{{ __('tasks.title') }}</h3>
        <div class="space-y-2">
            @forelse($project->tasks as $task)
                <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                   class="flex items-center justify-between p-3 rounded-lg border border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full
                            {{ $task->is_overdue ? 'bg-red-500' : '' }}
                            {{ !$task->is_overdue && $task->status === 'DONE' ? 'bg-green-500' : '' }}
                            {{ !$task->is_overdue && $task->status === 'DOING' ? 'bg-blue-500' : '' }}
                            {{ !$task->is_overdue && $task->status === 'WAITING' ? 'bg-yellow-500' : '' }}
                            {{ !$task->is_overdue && $task->status === 'TO_DO' ? 'bg-gray-400' : '' }}"></span>
                        <span class="text-sm font-medium">{{ $task->title }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($task->is_overdue)
                            <span class="text-xs text-red-600 font-semibold">OVERDUE</span>
                        @else
                            <span class="text-xs text-gray-400">{{ $task->status }}</span>
                        @endif
                        <span class="text-xs px-2 py-0.5 rounded-full
                            {{ $task->priority === 'URGENT' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $task->priority === 'HIGH' ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $task->priority === 'MEDIUM' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $task->priority === 'LOW' ? 'bg-gray-100 text-gray-600' : '' }}">
                            {{ $task->priority }}
                        </span>
                    </div>
                </a>
            @empty
                <p class="text-sm text-gray-400 text-center py-8">{{ __('tasks.empty') }}</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
