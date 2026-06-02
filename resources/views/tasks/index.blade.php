@extends('layouts.app')
@section('title', __('tasks.title').' — '.$project->name)
@section('header', $project->name)

@section('content')

{{-- Toolbar --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    {{-- Breadcrumb --}}
    <div class="flex items-center gap-1.5 text-sm text-gray-500 min-w-0">
        <a href="{{ route('projects.index') }}" class="hover:underline text-indigo-600 shrink-0">โปรเจกต์</a>
        <span>›</span>
        <a href="{{ route('projects.show', $project) }}" class="hover:underline text-indigo-600 truncate">{{ $project->name }}</a>
        <span>›</span>
        <span>{{ __('tasks.title') }}</span>
    </div>

    <div class="flex items-center gap-2 shrink-0">
        {{-- View toggle --}}
        <div class="flex rounded-lg border border-gray-200 dark:border-gray-600 overflow-hidden">
            <a href="{{ route('projects.tasks.index', [$project, 'view' => 'list']) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm transition
                      {{ $view === 'list' ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
                รายการ
            </a>
            <a href="{{ route('projects.tasks.index', [$project, 'view' => 'kanban']) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm transition border-l border-gray-200 dark:border-gray-600
                      {{ $view === 'kanban' ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                </svg>
                Kanban
            </a>
        </div>

        {{-- New task --}}
        @can('create', App\Models\Task::class)
            <a href="{{ route('projects.tasks.create', $project) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                {{ __('tasks.new') }}
            </a>
        @endcan
    </div>
</div>

{{-- =================== LIST VIEW =================== --}}
@if($view === 'list')
<div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600 text-xs uppercase tracking-wide text-gray-500">
            <tr>
                <th class="text-left px-4 py-3 font-medium">{{ __('tasks.title') }}</th>
                <th class="text-left px-4 py-3 font-medium hidden sm:table-cell">{{ __('tasks.status') }}</th>
                <th class="text-left px-4 py-3 font-medium hidden md:table-cell">{{ __('tasks.priority') }}</th>
                <th class="text-left px-4 py-3 font-medium hidden lg:table-cell">{{ __('tasks.assignees') }}</th>
                <th class="text-left px-4 py-3 font-medium hidden lg:table-cell">{{ __('tasks.due_date') }}</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($tasks as $task)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full shrink-0
                                {{ $task->is_overdue                        ? 'bg-red-500'    : '' }}
                                {{ !$task->is_overdue && $task->status==='DONE'    ? 'bg-green-500'  : '' }}
                                {{ !$task->is_overdue && $task->status==='DOING'   ? 'bg-blue-500'   : '' }}
                                {{ !$task->is_overdue && $task->status==='WAITING' ? 'bg-yellow-500' : '' }}
                                {{ !$task->is_overdue && $task->status==='TO_DO'   ? 'bg-gray-400'   : '' }}"></span>
                            <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                               class="font-medium hover:text-indigo-600 truncate max-w-[200px] sm:max-w-xs">{{ $task->title }}</a>
                        </div>
                        {{-- Mobile: show status + priority inline --}}
                        <div class="sm:hidden flex gap-1.5 mt-1 ml-4">
                            @if($task->is_overdue)
                                <span class="text-xs px-1.5 py-0.5 rounded bg-red-100 text-red-700 font-semibold">OVERDUE</span>
                            @else
                                <span class="text-xs px-1.5 py-0.5 rounded
                                    {{ $task->status==='DONE'    ? 'bg-green-100 text-green-700'  : '' }}
                                    {{ $task->status==='DOING'   ? 'bg-blue-100 text-blue-700'    : '' }}
                                    {{ $task->status==='WAITING' ? 'bg-yellow-100 text-yellow-700': '' }}
                                    {{ $task->status==='TO_DO'   ? 'bg-gray-100 text-gray-600'    : '' }}">{{ $task->status }}</span>
                            @endif
                            <span class="text-xs px-1.5 py-0.5 rounded
                                {{ $task->priority==='URGENT' ? 'bg-red-100 text-red-700'       : '' }}
                                {{ $task->priority==='HIGH'   ? 'bg-orange-100 text-orange-700' : '' }}
                                {{ $task->priority==='MEDIUM' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $task->priority==='LOW'    ? 'bg-gray-100 text-gray-600'     : '' }}">{{ $task->priority }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden sm:table-cell">
                        @if($task->is_overdue)
                            <span class="text-xs px-2 py-0.5 rounded-full font-semibold bg-red-100 text-red-700">OVERDUE</span>
                        @else
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                {{ $task->status==='DONE'    ? 'bg-green-100 text-green-700'   : '' }}
                                {{ $task->status==='DOING'   ? 'bg-blue-100 text-blue-700'     : '' }}
                                {{ $task->status==='WAITING' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $task->status==='TO_DO'   ? 'bg-gray-100 text-gray-600'     : '' }}">{{ $task->status }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            {{ $task->priority==='URGENT' ? 'bg-red-100 text-red-700'       : '' }}
                            {{ $task->priority==='HIGH'   ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $task->priority==='MEDIUM' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $task->priority==='LOW'    ? 'bg-gray-100 text-gray-600'     : '' }}">{{ $task->priority }}</span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <div class="flex -space-x-1.5">
                            @foreach($task->assignees->take(3) as $a)
                                <div class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900 border-2 border-white dark:border-gray-800 flex items-center justify-center text-xs font-bold text-indigo-700 dark:text-indigo-300" title="{{ $a->name }}">{{ strtoupper(substr($a->name,0,1)) }}</div>
                            @endforeach
                            @if($task->assignees->count() > 3)
                                <div class="w-6 h-6 rounded-full bg-gray-200 dark:bg-gray-600 border-2 border-white dark:border-gray-800 flex items-center justify-center text-xs text-gray-500">+{{ $task->assignees->count()-3 }}</div>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell text-gray-500 text-xs">{{ $task->due_date?->format('d M Y') ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                               class="p-1.5 rounded-lg text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            @can('update', $task)
                                <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                                   class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                            @endcan
                            @can('delete', $task)
                                <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task]) }}" onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-16 text-center text-gray-400">{{ __('tasks.empty') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif

{{-- =================== KANBAN VIEW =================== --}}
@if($view === 'kanban')
<div id="kanban-board" class="flex gap-4 overflow-x-auto pb-6 min-h-[70vh]" data-project="{{ $project->id }}">
    @foreach($columns as $status)
        @php
            $columnTasks = $tasksByStatus[$status] ?? collect();
            $headerColors = ['TO_DO'=>'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-200','DOING'=>'bg-blue-200 dark:bg-blue-800 text-blue-800 dark:text-blue-200','WAITING'=>'bg-yellow-200 dark:bg-yellow-800 text-yellow-800 dark:text-yellow-200','DONE'=>'bg-green-200 dark:bg-green-800 text-green-800 dark:text-green-200'];
            $colColors    = ['TO_DO'=>'bg-gray-50 dark:bg-gray-800/60','DOING'=>'bg-blue-50 dark:bg-blue-900/20','WAITING'=>'bg-yellow-50 dark:bg-yellow-900/20','DONE'=>'bg-green-50 dark:bg-green-900/20'];
            $labels       = ['TO_DO'=>'To Do','DOING'=>'Doing','WAITING'=>'Waiting','DONE'=>'Done'];
        @endphp
        <div class="shrink-0 w-72 flex flex-col rounded-xl border border-gray-200 dark:border-gray-700 {{ $colColors[$status] }} overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 {{ $headerColors[$status] }}">
                <h3 class="font-semibold text-sm">{{ $labels[$status] }}</h3>
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-white/40 dark:bg-black/20">{{ $columnTasks->count() }}</span>
            </div>
            <div class="kanban-col flex-1 p-2 space-y-2 min-h-24" data-status="{{ $status }}">
                @foreach($columnTasks->sortBy('task_order') as $task)
                    <div class="kanban-card bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600 p-3 cursor-grab active:cursor-grabbing shadow-sm hover:shadow-md transition-shadow select-none"
                         data-id="{{ $task->id }}" data-order="{{ $task->task_order }}">
                        <div class="flex items-start justify-between gap-1 mb-2">
                            <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                               class="text-sm font-medium hover:text-indigo-600 leading-tight line-clamp-2" onclick="event.stopPropagation()">{{ $task->title }}</a>
                            @if($task->is_overdue)
                                <span class="shrink-0 text-xs font-bold text-red-600 bg-red-100 dark:bg-red-900/40 px-1.5 py-0.5 rounded">!</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                            <span class="text-xs px-1.5 py-0.5 rounded font-medium
                                {{ $task->priority==='URGENT' ? 'bg-red-100 text-red-700'       : '' }}
                                {{ $task->priority==='HIGH'   ? 'bg-orange-100 text-orange-700' : '' }}
                                {{ $task->priority==='MEDIUM' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $task->priority==='LOW'    ? 'bg-gray-100 text-gray-500'     : '' }}">{{ $task->priority }}</span>
                            @if($task->due_date)
                                <span class="text-xs {{ $task->is_overdue ? 'text-red-600 font-semibold' : 'text-gray-400' }}">{{ $task->due_date->format('d M') }}</span>
                            @endif
                        </div>
                        @if($task->assignees->count())
                            <div class="flex -space-x-1.5 mt-2">
                                @foreach($task->assignees->take(4) as $a)
                                    <div class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900 border-2 border-white dark:border-gray-800 flex items-center justify-center text-xs font-bold text-indigo-700 dark:text-indigo-300" title="{{ $a->name }}">{{ strtoupper(substr($a->name,0,1)) }}</div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

<div id="save-indicator" class="fixed bottom-4 right-4 hidden items-center gap-2 px-4 py-2 bg-gray-800 text-white text-sm rounded-full shadow-lg">
    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
    Saving…
</div>
@endif

@endsection
