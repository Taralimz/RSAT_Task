<div>
    <label class="block text-sm font-medium mb-1">{{ __('projects.name') }} *</label>
    <input type="text" name="name" value="{{ old('name', $project->name ?? '') }}"
           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
</div>

<div>
    <label class="block text-sm font-medium mb-1">{{ __('projects.description') }}</label>
    <textarea name="description" rows="3"
              class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('description', $project->description ?? '') }}</textarea>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('projects.start_date') }}</label>
        <input type="date" name="start_date" value="{{ old('start_date', isset($project) ? $project->start_date?->format('Y-m-d') : '') }}"
               class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('projects.end_date') }}</label>
        <input type="date" name="end_date" value="{{ old('end_date', isset($project) ? $project->end_date?->format('Y-m-d') : '') }}"
               class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    </div>
</div>

<div>
    <label class="block text-sm font-medium mb-1">{{ __('projects.status') }} *</label>
    <select name="status" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        @foreach(['ACTIVE','COMPLETED','ON_HOLD'] as $s)
            <option value="{{ $s }}" {{ old('status', $project->status ?? 'ACTIVE') === $s ? 'selected' : '' }}>{{ $s }}</option>
        @endforeach
    </select>
</div>
