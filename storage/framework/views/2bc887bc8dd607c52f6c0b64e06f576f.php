<?php $__env->startSection('title', __('projects.edit')); ?>
<?php $__env->startSection('header', __('projects.edit')); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl">
    <form method="POST" action="<?php echo e(route('projects.update', $project)); ?>" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6 space-y-5">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <?php echo $__env->make('projects._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
                <?php echo e(__('common.save')); ?>

            </button>
            <a href="<?php echo e(route('projects.show', $project)); ?>" class="px-5 py-2 text-sm text-gray-600 dark:text-gray-400 hover:underline"><?php echo e(__('common.cancel')); ?></a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/scullyz/Desktop/RSAT_Task/rsat/resources/views/projects/edit.blade.php ENDPATH**/ ?>