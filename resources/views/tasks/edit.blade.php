@extends('layouts.app')
@section('title', __('tasks.edit'))
@section('header', __('tasks.edit'))

@section('content')
<div class="max-w-2xl">
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('projects.show', $project) }}" class="hover:underline">{{ $project->name }}</a>
        <span class="mx-1">›</span>
        <a href="{{ route('projects.tasks.show', [$project, $task]) }}" class="hover:underline">{{ $task->title }}</a>
        <span class="mx-1">›</span> {{ __('common.edit') }}
    </div>
    <form method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}"
          class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6 space-y-5">
        @csrf @method('PUT')
        @include('tasks._form')
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
                {{ __('common.save') }}
            </button>
            <a href="{{ route('projects.tasks.show', [$project, $task]) }}" class="px-5 py-2 text-sm text-gray-600 dark:text-gray-400 hover:underline">{{ __('common.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
