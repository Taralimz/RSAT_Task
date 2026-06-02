<div>
    <label class="block text-sm font-medium mb-1"><?php echo e(__('projects.name')); ?> *</label>
    <input type="text" name="name" value="<?php echo e(old('name', $project->name ?? '')); ?>"
           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
</div>

<div>
    <label class="block text-sm font-medium mb-1"><?php echo e(__('projects.description')); ?></label>
    <textarea name="description" rows="3"
              class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"><?php echo e(old('description', $project->description ?? '')); ?></textarea>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1"><?php echo e(__('projects.start_date')); ?></label>
        <input type="date" name="start_date" value="<?php echo e(old('start_date', isset($project) ? $project->start_date?->format('Y-m-d') : '')); ?>"
               class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1"><?php echo e(__('projects.end_date')); ?></label>
        <input type="date" name="end_date" value="<?php echo e(old('end_date', isset($project) ? $project->end_date?->format('Y-m-d') : '')); ?>"
               class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    </div>
</div>

<div>
    <label class="block text-sm font-medium mb-1"><?php echo e(__('projects.status')); ?> *</label>
    <select name="status" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        <?php $__currentLoopData = ['ACTIVE','COMPLETED','ON_HOLD']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s); ?>" <?php echo e(old('status', $project->status ?? 'ACTIVE') === $s ? 'selected' : ''); ?>><?php echo e($s); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<?php /**PATH /Users/scullyz/Desktop/RSAT_Task/rsat/resources/views/projects/_form.blade.php ENDPATH**/ ?>