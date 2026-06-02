@extends('layouts.app')
@section('title', 'Kanban — '.$project->name)
@section('header', 'Kanban — '.$project->name)

@section('content')
<div class="flex gap-2 mb-4 items-center">
    <a href="{{ route('projects.show', $project) }}" class="text-sm text-indigo-600 hover:underline">← {{ $project->name }}</a>
    @can('create', App\Models\Task::class)
        <a href="{{ route('projects.tasks.create', $project) }}"
           class="ml-auto px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg">+ {{ __('tasks.new') }}</a>
    @endcan
</div>

{{-- Kanban Board --}}
<div id="kanban-board"
     class="flex gap-4 overflow-x-auto pb-6 min-h-[70vh]"
     data-project="{{ $project->id }}">

    @foreach($columns as $status)
        @php
            $columnTasks = $tasks[$status] ?? collect();
            $headerColors = [
                'TO_DO'   => 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-200',
                'DOING'   => 'bg-blue-200 dark:bg-blue-800 text-blue-800 dark:text-blue-200',
                'WAITING' => 'bg-yellow-200 dark:bg-yellow-800 text-yellow-800 dark:text-yellow-200',
                'DONE'    => 'bg-green-200 dark:bg-green-800 text-green-800 dark:text-green-200',
            ];
            $colColors = [
                'TO_DO'   => 'bg-gray-50 dark:bg-gray-800/60',
                'DOING'   => 'bg-blue-50 dark:bg-blue-900/20',
                'WAITING' => 'bg-yellow-50 dark:bg-yellow-900/20',
                'DONE'    => 'bg-green-50 dark:bg-green-900/20',
            ];
            $labels = [
                'TO_DO'   => 'To Do',
                'DOING'   => 'Doing',
                'WAITING' => 'Waiting',
                'DONE'    => 'Done',
            ];
        @endphp

        <div class="shrink-0 w-72 flex flex-col rounded-xl border border-gray-200 dark:border-gray-700 {{ $colColors[$status] }} overflow-hidden">

            {{-- Column header --}}
            <div class="flex items-center justify-between px-4 py-3 {{ $headerColors[$status] }}">
                <h3 class="font-semibold text-sm">{{ $labels[$status] }}</h3>
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-white/40 dark:bg-black/20">
                    {{ $columnTasks->count() }}
                </span>
            </div>

            {{-- Drop zone --}}
            <div class="kanban-col flex-1 p-2 space-y-2 min-h-24"
                 data-status="{{ $status }}">

                @foreach($columnTasks->sortBy('task_order') as $task)
                    <div class="kanban-card group bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600
                                p-3 cursor-grab active:cursor-grabbing shadow-sm hover:shadow-md
                                select-none transition-shadow"
                         data-id="{{ $task->id }}"
                         data-order="{{ $task->task_order }}">

                        {{-- Title + overdue badge --}}
                        <div class="flex items-start justify-between gap-1 mb-2">
                            <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                               class="text-sm font-medium hover:text-indigo-600 leading-tight line-clamp-2"
                               onclick="event.stopPropagation()">
                                {{ $task->title }}
                            </a>
                            @if($task->is_overdue)
                                <span class="shrink-0 text-xs font-bold text-red-600 bg-red-100 dark:bg-red-900/40 px-1.5 py-0.5 rounded">!</span>
                            @endif
                        </div>

                        {{-- Priority + due date --}}
                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                            <span class="text-xs px-1.5 py-0.5 rounded font-medium
                                {{ $task->priority === 'URGENT' ? 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300' : '' }}
                                {{ $task->priority === 'HIGH'   ? 'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300' : '' }}
                                {{ $task->priority === 'MEDIUM' ? 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300' : '' }}
                                {{ $task->priority === 'LOW'    ? 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400' : '' }}">
                                {{ $task->priority }}
                            </span>
                            @if($task->due_date)
                                <span class="text-xs {{ $task->is_overdue ? 'text-red-600 font-semibold' : 'text-gray-400' }}">
                                    {{ $task->due_date->format('d M') }}
                                </span>
                            @endif
                        </div>

                        {{-- Assignee avatars --}}
                        @if($task->assignees->count())
                            <div class="flex -space-x-1.5 mt-2">
                                @foreach($task->assignees->take(4) as $a)
                                    <div class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900
                                                border-2 border-white dark:border-gray-800
                                                flex items-center justify-center
                                                text-xs font-bold text-indigo-700 dark:text-indigo-300"
                                         title="{{ $a->name }}">
                                        {{ strtoupper(substr($a->name, 0, 1)) }}
                                    </div>
                                @endforeach
                                @if($task->assignees->count() > 4)
                                    <div class="w-6 h-6 rounded-full bg-gray-200 dark:bg-gray-600 border-2 border-white dark:border-gray-800 flex items-center justify-center text-xs text-gray-500">
                                        +{{ $task->assignees->count() - 4 }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

{{-- Save indicator --}}
<div id="save-indicator"
     class="fixed bottom-4 right-4 hidden items-center gap-2 px-4 py-2 bg-gray-800 text-white text-sm rounded-full shadow-lg">
    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
    </svg>
    Saving…
</div>

{{-- Kanban init is handled by app.js (initKanbanIfPresent) --}}
@endsection
