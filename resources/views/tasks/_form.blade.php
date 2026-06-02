<div>
    <label class="block text-sm font-medium mb-1">{{ __('tasks.title') }} *</label>
    <input type="text" name="title" value="{{ old('title', $task->title ?? '') }}"
           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
</div>

<div>
    <label class="block text-sm font-medium mb-1">{{ __('tasks.description') }}</label>
    <textarea name="description" rows="3"
              class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('description', $task->description ?? '') }}</textarea>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('tasks.priority') }} *</label>
        <select name="priority" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            @foreach(['LOW','MEDIUM','HIGH','URGENT'] as $p)
                <option value="{{ $p }}" {{ old('priority', $task->priority ?? 'MEDIUM') === $p ? 'selected' : '' }}>{{ $p }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('tasks.status') }} *</label>
        <select name="status" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            @foreach(['TO_DO','DOING','WAITING','DONE'] as $s)
                <option value="{{ $s }}" {{ old('status', $task->status ?? 'TO_DO') === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('tasks.start_date') }}</label>
        <input type="date" name="start_date" value="{{ old('start_date', isset($task) ? $task->start_date?->format('Y-m-d') : '') }}"
               class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('tasks.due_date') }}</label>
        <input type="date" name="due_date" value="{{ old('due_date', isset($task) ? $task->due_date?->format('Y-m-d') : '') }}"
               class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    </div>
</div>

@php
    $selectedAssignees = old('assignees',
        isset($task) ? $task->assignees->pluck('id')->map(fn($id)=>(string)$id)->toArray() : []
    );
@endphp

<div>
    <label class="block text-sm font-medium mb-1">{{ __('tasks.assignees') }}</label>

    {{-- Search box --}}
    <input type="text" id="assignee-search"
           placeholder="ค้นหาชื่อ / แผนก / ตำแหน่ง…"
           oninput="filterAssignees(this.value)"
           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm mb-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">

    {{-- Selected badges --}}
    <div id="assignee-badges" class="flex flex-wrap gap-1 mb-2 min-h-[24px]"></div>

    {{-- Scrollable checklist --}}
    <div class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 overflow-y-auto"
         style="max-height:200px" id="assignee-list">
        @foreach($users as $user)
            <label id="row-{{ $user->id }}"
                   class="assignee-row flex items-center gap-3 px-3 py-2 cursor-pointer hover:bg-indigo-50 dark:hover:bg-indigo-900/30 select-none transition"
                   data-name="{{ strtolower($user->name) }}"
                   data-dept="{{ strtolower($user->department ?? '') }}"
                   data-role="{{ strtolower($user->role) }}">
                <input type="checkbox" name="assignees[]" value="{{ $user->id }}"
                       {{ in_array((string)$user->id, $selectedAssignees) ? 'checked' : '' }}
                       class="w-4 h-4 rounded text-indigo-600 border-gray-300 focus:ring-indigo-500"
                       onchange="updateBadges()">
                <div class="w-7 h-7 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-xs font-bold text-indigo-600 dark:text-indigo-300 shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium truncate">{{ $user->name }}</p>
                    <p class="text-xs text-gray-400">{{ $user->role }}{{ $user->department ? ' · '.$user->department : '' }}</p>
                </div>
            </label>
        @endforeach
    </div>
    <p class="text-xs text-gray-400 mt-1" id="assignee-count">{{ $users->count() }} คน</p>
</div>

<script>
function filterAssignees(q) {
    q = q.toLowerCase();
    let visible = 0;
    document.querySelectorAll('.assignee-row').forEach(row => {
        const match = !q || row.dataset.name.includes(q) || row.dataset.dept.includes(q) || row.dataset.role.includes(q);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('assignee-count').textContent = visible + ' คน';
}
function updateBadges() {
    const badges = document.getElementById('assignee-badges');
    badges.innerHTML = '';
    document.querySelectorAll('#assignee-list input[type=checkbox]:checked').forEach(cb => {
        const label = cb.closest('label');
        const name = label.querySelector('p.font-medium').textContent.trim();
        const span = document.createElement('span');
        span.className = 'inline-flex items-center gap-1 px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded-full text-xs font-medium';
        span.innerHTML = name + ' <button type="button" onclick="this.closest(\'label\').querySelector(\'input\').click()" class="hover:text-red-500 ml-0.5 leading-none">×</button>';
        badges.appendChild(span);
    });
}
// init badges on load
document.addEventListener('DOMContentLoaded', updateBadges);
</script>

<div>
    <label class="block text-sm font-medium mb-1">{{ __('tasks.reviewed_by') }}</label>
    <select name="reviewed_by" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        <option value="">— {{ __('common.none') }} —</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}" {{ old('reviewed_by', $task->reviewed_by ?? '') == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
</div>
