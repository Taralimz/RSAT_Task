<?php $__env->startSection('title', __('projects.title')); ?>
<?php $__env->startSection('header', __('projects.title')); ?>

<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($projects->total()); ?> <?php echo e(__('projects.total')); ?></p>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Project::class)): ?>
        <a href="<?php echo e(route('projects.create')); ?>"
           class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <?php echo e(__('projects.new')); ?>

        </a>
    <?php endif; ?>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 flex flex-col gap-3 hover:shadow-md transition">
            <div class="flex items-start justify-between gap-2">
                <h2 class="font-semibold text-base"><?php echo e($project->name); ?></h2>
                <span class="shrink-0 text-xs px-2 py-1 rounded-full font-medium
                    <?php echo e($project->status === 'ACTIVE' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : ''); ?>

                    <?php echo e($project->status === 'COMPLETED' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300' : ''); ?>

                    <?php echo e($project->status === 'ON_HOLD' ? 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300' : ''); ?>">
                    <?php echo e($project->status); ?>

                </span>
            </div>
            <?php if($project->description): ?>
                <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2"><?php echo e($project->description); ?></p>
            <?php endif; ?>
            <div class="text-xs text-gray-400 space-y-1">
                <div><?php echo e(__('projects.tasks_count', ['count' => $project->tasks_count])); ?></div>
                <?php if($project->end_date): ?>
                    <div><?php echo e(__('projects.due')); ?>: <?php echo e($project->end_date->format('d M Y')); ?></div>
                <?php endif; ?>
            </div>
            <div class="flex items-center justify-between mt-auto pt-3 border-t border-gray-100 dark:border-gray-700">
                
                <div class="flex items-center gap-1">
                    <a href="<?php echo e(route('projects.show', $project)); ?>"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:bg-indigo-900/40 dark:text-indigo-300 dark:hover:bg-indigo-900/70 transition">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <?php echo e(__('common.view')); ?>

                    </a>
                    <a href="<?php echo e(route('kanban.index', $project)); ?>"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium bg-violet-50 text-violet-700 hover:bg-violet-100 dark:bg-violet-900/40 dark:text-violet-300 dark:hover:bg-violet-900/70 transition">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
                        Kanban
                    </a>
                </div>
                
                <div class="flex items-center gap-1">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $project)): ?>
                        <a href="<?php echo e(route('projects.edit', $project)); ?>"
                           class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition" title="<?php echo e(__('common.edit')); ?>">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $project)): ?>
                        <form method="POST" action="<?php echo e(route('projects.destroy', $project)); ?>" class="inline"
                              onsubmit="return confirm('<?php echo e(__('common.confirm_delete')); ?>')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 transition" title="<?php echo e(__('common.delete')); ?>">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-3 text-center py-20 text-gray-400"><?php echo e(__('projects.empty')); ?></div>
    <?php endif; ?>
</div>

<div class="mt-6"><?php echo e($projects->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/scullyz/Desktop/RSAT_Task/rsat/resources/views/projects/index.blade.php ENDPATH**/ ?>