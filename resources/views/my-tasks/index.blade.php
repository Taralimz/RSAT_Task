@extends('layouts.app')
@section('title', __('nav.my_tasks'))
@section('header', __('nav.my_tasks'))

@section('content')

{{-- Toolbar --}}
<div class="flex flex-wrap items-center gap-3 mb-5">
    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-2 flex-1">
        <input type="hidden" name="view" value="{{ $view }}">
        <select name="status" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-1.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            <option value="">{{ __('tasks.all_statuses') }}</option>
            @foreach(['TO_DO','DOING','WAITING','DONE'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        <select name="priority" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-1.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            <option value="">{{ __('tasks.all_priorities') }}</option>
            @foreach(['LOW','MEDIUM','HIGH','URGENT'] as $p)
                <option value="{{ $p }}" {{ request('priority') === $p ? 'selected' : '' }}>{{ $p }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg">{{ __('common.filter') }}</button>
        <a href="{{ route('my-tasks.index', ['view' => $view]) }}" class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 text-sm rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">{{ __('common.reset') }}</a>
    </form>

    {{-- View toggle --}}
    <div class="flex rounded-lg border border-gray-200 dark:border-gray-600 overflow-hidden shrink-0">
        <a href="{{ route('my-tasks.index', array_merge(request()->except('view'), ['view' => 'list'])) }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm transition
                  {{ $view === 'list' ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            รายการ
        </a>
        <a href="{{ route('my-tasks.index', array_merge(request()->except('view'), ['view' => 'kanban'])) }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm transition border-l border-gray-200 dark:border-gray-600
                  {{ $view === 'kanban' ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
            Kanban
        </a>
    </div>
</div>

{{-- ===== LIST VIEW ===== --}}
@if($view === 'list')
<div class="space-y-2">
    @forelse($tasks as $task)
        <a href="{{ route('projects.tasks.show', [$task->project, $task]) }}"
           class="flex items-center justify-between p-4 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 hover:shadow-md transition">
            <div class="flex items-start gap-3 min-w-0">
                <span class="mt-1.5 w-2.5 h-2.5 rounded-full shrink-0
                    {{ $task->is_overdue                        ? 'bg-red-500'    : '' }}
                    {{ !$task->is_overdue && $task->status==='DONE'    ? 'bg-green-500'  : '' }}
                    {{ !$task->is_overdue && $task->status==='DOING'   ? 'bg-blue-500'   : '' }}
                    {{ !$task->is_overdue && $task->status==='WAITING' ? 'bg-yellow-500' : '' }}
                    {{ !$task->is_overdue && $task->status==='TO_DO'   ? 'bg-gray-400'   : '' }}"></span>
                <div class="min-w-0">
                    <p class="font-medium text-sm truncate">{{ $task->title }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $task->project->name }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0 ml-3">
                @if($task->is_overdue)
                    <span class="text-xs text-red-600 font-semibold">OVERDUE</span>
                @else
                    <span class="text-xs text-gray-400 hidden sm:inline">{{ $task->status }}</span>
                @endif
                <span class="text-xs px-2 py-0.5 rounded-full hidden sm:inline
                    {{ $task->priority==='URGENT' ? 'bg-red-100 text-red-700'       : '' }}
                    {{ $task->priority==='HIGH'   ? 'bg-orange-100 text-orange-700' : '' }}
                    {{ $task->priority==='MEDIUM' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $task->priority==='LOW'    ? 'bg-gray-100 text-gray-600'     : '' }}">
                    {{ $task->priority }}
                </span>
                @if($task->due_date)
                    <span class="text-xs {{ $task->is_overdue ? 'text-red-600' : 'text-gray-400' }}">{{ $task->due_date->format('d M Y') }}</span>
                @endif
            </div>
        </a>
    @empty
        <div class="text-center py-20 text-gray-400">{{ __('tasks.my_empty') }}</div>
    @endforelse
</div>
<div class="mt-5">{{ $tasks->links() }}</div>
@endif

{{-- ===== KANBAN VIEW ===== --}}
@if($view === 'kanban')
<div class="flex gap-4 overflow-x-auto pb-6 min-h-[60vh]">
    @php
        $labels      = ['TO_DO'=>'To Do','DOING'=>'Doing','WAITING'=>'Waiting','DONE'=>'Done'];
        $headerColors= ['TO_DO'=>'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-200','DOING'=>'bg-blue-200 dark:bg-blue-800 text-blue-800 dark:text-blue-200','WAITING'=>'bg-yellow-200 dark:bg-yellow-800 text-yellow-800 dark:text-yellow-200','DONE'=>'bg-green-200 dark:bg-green-800 text-green-800 dark:text-green-200'];
        $colColors   = ['TO_DO'=>'bg-gray-50 dark:bg-gray-800/60','DOING'=>'bg-blue-50 dark:bg-blue-900/20','WAITING'=>'bg-yellow-50 dark:bg-yellow-900/20','DONE'=>'bg-green-50 dark:bg-green-900/20'];
    @endphp
    @foreach($columns as $status)
        @php $col = $tasksByStatus[$status] ?? collect(); @endphp
        <div class="shrink-0 w-72 flex flex-col rounded-xl border border-gray-200 dark:border-gray-700 {{ $colColors[$status] }} overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 {{ $headerColors[$status] }}">
                <h3 class="font-semibold text-sm">{{ $labels[$status] }}</h3>
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-white/40 dark:bg-black/20">{{ $col->count() }}</span>
            </div>
            <div class="flex-1 p-2 space-y-2 min-h-24">
                @foreach($col->sortBy('task_order') as $task)
                    <a href="{{ route('projects.tasks.show', [$task->project, $task]) }}"
                       class="block bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600 p-3 shadow-sm hover:shadow-md transition">
                        <div class="flex items-start justify-between gap-1 mb-1.5">
                            <p class="text-sm font-medium leading-tight line-clamp-2">{{ $task->title }}</p>
                            @if($task->is_overdue)
                                <span class="shrink-0 text-xs font-bold text-red-600 bg-red-100 px-1.5 py-0.5 rounded">!</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-400 mb-1.5">{{ $task->project->name }}</p>
                        <div class="flex items-center gap-1.5">
                            <span class="text-xs px-1.5 py-0.5 rounded font-medium
                                {{ $task->priority==='URGENT' ? 'bg-red-100 text-red-700'       : '' }}
                                {{ $task->priority==='HIGH'   ? 'bg-orange-100 text-orange-700' : '' }}
                                {{ $task->priority==='MEDIUM' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $task->priority==='LOW'    ? 'bg-gray-100 text-gray-500'     : '' }}">{{ $task->priority }}</span>
                            @if($task->due_date)
                                <span class="text-xs {{ $task->is_overdue ? 'text-red-600 font-semibold' : 'text-gray-400' }}">{{ $task->due_date->format('d M') }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endif

@endsection
