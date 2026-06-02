@extends('layouts.app')
@section('title', __('nav.notifications'))
@section('header', __('nav.notifications'))

@section('content')
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-gray-500">{{ $notifications->total() }} {{ __('notifications.total') }}</p>
    <form method="POST" action="{{ route('notifications.mark-read') }}">
        @csrf
        <button class="text-sm text-indigo-600 hover:underline">{{ __('notifications.mark_all_read') }}</button>
    </form>
</div>

<div class="space-y-2">
    @forelse($notifications as $notif)
        <div class="flex items-start gap-4 p-4 bg-white dark:bg-gray-800 rounded-xl border {{ $notif->read_at ? 'border-gray-200 dark:border-gray-700' : 'border-indigo-300 dark:border-indigo-600' }} transition">
            <div class="w-2 h-2 mt-2 rounded-full shrink-0 {{ $notif->read_at ? 'bg-gray-300' : 'bg-indigo-500' }}"></div>
            <div class="flex-1">
                <p class="text-sm">{{ $notif->data['message'] ?? 'Notification' }}</p>
                @if(isset($notif->data['task_id']))
                    <a href="{{ route('projects.tasks.show', [$notif->data['project_id'], $notif->data['task_id']]) }}"
                       class="text-xs text-indigo-600 hover:underline mt-1 block">{{ __('notifications.view_task') }}</a>
                @endif
                <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
            </div>
            @if(!$notif->read_at)
                <form method="POST" action="{{ route('notifications.mark-read') }}">
                    @csrf
                    <input type="hidden" name="id" value="{{ $notif->id }}">
                    <button class="text-xs text-gray-400 hover:text-indigo-600">✓</button>
                </form>
            @endif
        </div>
    @empty
        <div class="text-center py-20 text-gray-400">{{ __('notifications.empty') }}</div>
    @endforelse
</div>

<div class="mt-6">{{ $notifications->links() }}</div>
@endsection
