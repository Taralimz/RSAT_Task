@extends('layouts.app')
@section('title', $task->title)
@section('header', $task->title)

@section('content')
<div class="mb-4 text-sm text-gray-500 dark:text-gray-400">
    <a href="{{ route('projects.show', $project) }}" class="hover:underline">{{ $project->name }}</a>
    <span class="mx-1">›</span> {{ $task->title }}
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Main panel --}}
    <div class="xl:col-span-2 space-y-5">

        {{-- Header card --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                @if($task->is_overdue)
                    <span class="text-xs px-2 py-1 bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300 rounded-full font-semibold">OVERDUE</span>
                @else
                    <span class="text-xs px-2 py-1 rounded-full font-medium
                        {{ $task->status === 'DONE' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $task->status === 'DOING' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $task->status === 'WAITING' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $task->status === 'TO_DO' ? 'bg-gray-100 text-gray-600' : '' }}">
                        {{ $task->status }}
                    </span>
                @endif
                <span class="text-xs px-2 py-1 rounded-full font-medium
                    {{ $task->priority === 'URGENT' ? 'bg-red-100 text-red-700' : '' }}
                    {{ $task->priority === 'HIGH' ? 'bg-orange-100 text-orange-700' : '' }}
                    {{ $task->priority === 'MEDIUM' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $task->priority === 'LOW' ? 'bg-gray-100 text-gray-600' : '' }}">
                    {{ $task->priority }}
                </span>
            </div>

            @if($task->description)
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">{{ $task->description }}</p>
            @endif

            @can('update', $task)
                {{-- Quick status change --}}
                <form method="POST" action="{{ route('projects.tasks.status', [$project, $task]) }}" class="flex flex-wrap gap-2 mb-4">
                    @csrf @method('PATCH')
                    @foreach(['TO_DO','DOING','WAITING','DONE'] as $s)
                        <button type="submit" name="status" value="{{ $s }}"
                                class="text-xs px-3 py-1 rounded-full border transition
                                {{ $task->status === $s ? 'bg-indigo-600 text-white border-indigo-600' : 'border-gray-300 dark:border-gray-600 hover:border-indigo-400' }}">
                            {{ $s }}
                        </button>
                    @endforeach
                </form>
            @endcan

            <div class="flex gap-3">
                @can('update', $task)
                    <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                       class="text-sm text-indigo-600 hover:underline">{{ __('common.edit') }}</a>
                @endcan
                @can('delete', $task)
                    <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                          onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                        @csrf @method('DELETE')
                        <button class="text-sm text-red-500 hover:underline">{{ __('common.delete') }}</button>
                    </form>
                @endcan
            </div>
        </div>

        {{-- Checklist --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="font-semibold mb-3">{{ __('tasks.checklist') }}</h3>
            <div class="space-y-2 mb-4" id="checklist-items">
                @foreach($task->checklists as $item)
                    <div class="flex items-center gap-3" x-data>
                        <input type="checkbox" {{ $item->is_done ? 'checked' : '' }}
                               class="w-4 h-4 rounded cursor-pointer"
                               @change="fetch('{{ route('projects.tasks.checklists.toggle', [$project, $task, $item]) }}', {method:'PATCH', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}})">
                        <span class="text-sm {{ $item->is_done ? 'line-through text-gray-400' : '' }}">{{ $item->item_text }}</span>
                    </div>
                @endforeach
            </div>
            @can('update', $task)
                <form method="POST" action="{{ route('projects.tasks.checklists.store', [$project, $task]) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="item_text" placeholder="{{ __('tasks.checklist_placeholder') }}"
                           class="flex-1 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <button type="submit" class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg">{{ __('common.add') }}</button>
                </form>
            @endcan
        </div>

        {{-- Comments --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="font-semibold mb-3">{{ __('tasks.comments') }}</h3>
            <div class="space-y-3 mb-4">
                @foreach($task->comments as $comment)
                    <div class="flex gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-xs font-bold text-indigo-600 shrink-0">
                            {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="flex items-baseline gap-2">
                                <span class="text-sm font-medium">{{ $comment->user->name }}</span>
                                <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $comment->comment_text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <form method="POST" action="{{ route('projects.tasks.comments.store', [$project, $task]) }}" class="flex gap-2">
                @csrf
                <input type="text" name="comment_text" placeholder="{{ __('tasks.comment_placeholder') }}"
                       class="flex-1 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <button type="submit" class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg">{{ __('common.send') }}</button>
            </form>
        </div>

        {{-- Attachments --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="font-semibold mb-3">{{ __('tasks.attachments') }}</h3>
            <div class="space-y-2 mb-4">
                @foreach($task->attachments as $att)
                    <div class="flex items-center gap-2 p-2 rounded-lg border border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate">{{ $att->file_name }}</p>
                            <p class="text-xs text-gray-400">{{ $att->uploader->name }} · {{ $att->created_at->format('d M Y') }}</p>
                        </div>
                        <a href="{{ route('projects.tasks.attachments.download', [$project, $task, $att]) }}"
                           class="shrink-0 p-1.5 text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-lg transition" title="ดาวน์โหลด">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                        @can('update', $task)
                        <form method="POST" action="{{ route('projects.tasks.attachments.destroy', [$project, $task, $att]) }}"
                              onsubmit="return confirm('ลบไฟล์แนบนี้?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="shrink-0 p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition" title="ลบ">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                        @endcan
                    </div>
                @endforeach
            </div>
            @can('update', $task)
                <form method="POST" action="{{ route('projects.tasks.attachments.store', [$project, $task]) }}" enctype="multipart/form-data" class="flex gap-2">
                    @csrf
                    <input type="file" name="file" class="text-sm text-gray-500 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <button type="submit" class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg">{{ __('common.upload') }}</button>
                </form>
            @endcan
        </div>
    </div>

    {{-- Side panel --}}
    <div class="space-y-5">
        {{-- Meta --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 space-y-4">
            <div>
                <span class="text-xs font-medium text-gray-400 uppercase">{{ __('tasks.assignees') }}</span>
                <div class="mt-2 flex flex-wrap gap-1">
                    @foreach($task->assignees as $assignee)
                        <span class="text-xs px-2 py-1 bg-indigo-50 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 rounded-full">{{ $assignee->name }}</span>
                    @endforeach
                </div>
            </div>
            @if($task->reviewer)
            <div>
                <span class="text-xs font-medium text-gray-400 uppercase">{{ __('tasks.reviewed_by') }}</span>
                <p class="mt-1 text-sm">{{ $task->reviewer->name }}</p>
            </div>
            @endif
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div>
                    <span class="text-xs font-medium text-gray-400 uppercase block">{{ __('tasks.start_date') }}</span>
                    {{ $task->start_date?->format('d M Y') ?? '—' }}
                </div>
                <div>
                    <span class="text-xs font-medium text-gray-400 uppercase block">{{ __('tasks.due_date') }}</span>
                    <span class="{{ $task->is_overdue ? 'text-red-600 font-semibold' : '' }}">
                        {{ $task->due_date?->format('d M Y') ?? '—' }}
                    </span>
                </div>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-400 uppercase">{{ __('tasks.created_by') }}</span>
                <p class="mt-1 text-sm">{{ $task->creator->name }}</p>
            </div>
        </div>

        {{-- Activity log --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="font-semibold mb-3 text-sm">{{ __('tasks.activity') }}</h3>
            <div class="space-y-3">
                @foreach($task->activityLogs->take(10) as $log)
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ $log->user->name }}</span>
                        {{ $log->action }}
                        <span class="block text-gray-400">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
