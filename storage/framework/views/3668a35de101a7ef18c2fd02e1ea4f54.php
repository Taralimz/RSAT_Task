<?php $__env->startSection('title', $project->name); ?>
<?php $__env->startSection('header', $project->name); ?>

<?php $__env->startSection('content'); ?>
<div class="flex gap-3 mb-6">
    <a href="<?php echo e(route('kanban.index', $project)); ?>"
       class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Kanban Board</a>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Task::class)): ?>
        <a href="<?php echo e(route('projects.tasks.create', $project)); ?>"
           class="px-4 py-2 border border-indigo-600 text-indigo-600 hover:bg-indigo-50 dark:hover:bg-gray-700 text-sm font-medium rounded-lg"><?php echo e(__('tasks.new')); ?></a>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $project)): ?>
        <a href="<?php echo e(route('projects.edit', $project)); ?>"
           class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700"><?php echo e(__('common.edit')); ?></a>
    <?php endif; ?>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    
    <div class="xl:col-span-1 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 space-y-4">
        <div>
            <span class="text-xs font-medium text-gray-400 uppercase"><?php echo e(__('projects.status')); ?></span>
            <p class="mt-1 font-semibold"><?php echo e($project->status); ?></p>
        </div>
        <?php if($project->description): ?>
        <div>
            <span class="text-xs font-medium text-gray-400 uppercase"><?php echo e(__('projects.description')); ?></span>
            <p class="mt-1 text-sm"><?php echo e($project->description); ?></p>
        </div>
        <?php endif; ?>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <span class="text-xs font-medium text-gray-400 uppercase"><?php echo e(__('projects.start_date')); ?></span>
                <p class="mt-1 text-sm"><?php echo e($project->start_date?->format('d M Y') ?? '—'); ?></p>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-400 uppercase"><?php echo e(__('projects.end_date')); ?></span>
                <p class="mt-1 text-sm"><?php echo e($project->end_date?->format('d M Y') ?? '—'); ?></p>
            </div>
        </div>
        <div>
            <span class="text-xs font-medium text-gray-400 uppercase"><?php echo e(__('projects.created_by')); ?></span>
            <p class="mt-1 text-sm"><?php echo e($project->creator->name); ?></p>
        </div>
    </div>

    
    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <h3 class="font-semibold mb-4"><?php echo e(__('tasks.title')); ?></h3>
        <div class="space-y-2">
            <?php $__empty_1 = true; $__currentLoopData = $project->tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('projects.tasks.show', [$project, $task])); ?>"
                   class="flex items-center justify-between p-3 rounded-lg border border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full
                            <?php echo e($task->is_overdue ? 'bg-red-500' : ''); ?>

                            <?php echo e(!$task->is_overdue && $task->status === 'DONE' ? 'bg-green-500' : ''); ?>

                            <?php echo e(!$task->is_overdue && $task->status === 'DOING' ? 'bg-blue-500' : ''); ?>

                            <?php echo e(!$task->is_overdue && $task->status === 'WAITING' ? 'bg-yellow-500' : ''); ?>

                            <?php echo e(!$task->is_overdue && $task->status === 'TO_DO' ? 'bg-gray-400' : ''); ?>"></span>
                        <span class="text-sm font-medium"><?php echo e($task->title); ?></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php if($task->is_overdue): ?>
                            <span class="text-xs text-red-600 font-semibold">OVERDUE</span>
                        <?php else: ?>
                            <span class="text-xs text-gray-400"><?php echo e($task->status); ?></span>
                        <?php endif; ?>
                        <span class="text-xs px-2 py-0.5 rounded-full
                            <?php echo e($task->priority === 'URGENT' ? 'bg-red-100 text-red-700' : ''); ?>

                            <?php echo e($task->priority === 'HIGH' ? 'bg-orange-100 text-orange-700' : ''); ?>

                            <?php echo e($task->priority === 'MEDIUM' ? 'bg-yellow-100 text-yellow-700' : ''); ?>

                            <?php echo e($task->priority === 'LOW' ? 'bg-gray-100 text-gray-600' : ''); ?>">
                            <?php echo e($task->priority); ?>

                        </span>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-gray-400 text-center py-8"><?php echo e(__('tasks.empty')); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/scullyz/Desktop/RSAT_Task/rsat/resources/views/projects/show.blade.php ENDPATH**/ ?>