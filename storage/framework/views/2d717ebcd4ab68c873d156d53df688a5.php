<?php $__env->startSection('title', __('nav.notifications')); ?>
<?php $__env->startSection('header', __('nav.notifications')); ?>

<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-gray-500"><?php echo e($notifications->total()); ?> <?php echo e(__('notifications.total')); ?></p>
    <form method="POST" action="<?php echo e(route('notifications.mark-read')); ?>">
        <?php echo csrf_field(); ?>
        <button class="text-sm text-indigo-600 hover:underline"><?php echo e(__('notifications.mark_all_read')); ?></button>
    </form>
</div>

<div class="space-y-2">
    <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-start gap-4 p-4 bg-white dark:bg-gray-800 rounded-xl border <?php echo e($notif->read_at ? 'border-gray-200 dark:border-gray-700' : 'border-indigo-300 dark:border-indigo-600'); ?> transition">
            <div class="w-2 h-2 mt-2 rounded-full shrink-0 <?php echo e($notif->read_at ? 'bg-gray-300' : 'bg-indigo-500'); ?>"></div>
            <div class="flex-1">
                <p class="text-sm"><?php echo e($notif->data['message'] ?? 'Notification'); ?></p>
                <?php if(isset($notif->data['task_id'])): ?>
                    <a href="<?php echo e(route('projects.tasks.show', [$notif->data['project_id'], $notif->data['task_id']])); ?>"
                       class="text-xs text-indigo-600 hover:underline mt-1 block"><?php echo e(__('notifications.view_task')); ?></a>
                <?php endif; ?>
                <p class="text-xs text-gray-400 mt-1"><?php echo e($notif->created_at->diffForHumans()); ?></p>
            </div>
            <?php if(!$notif->read_at): ?>
                <form method="POST" action="<?php echo e(route('notifications.mark-read')); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo e($notif->id); ?>">
                    <button class="text-xs text-gray-400 hover:text-indigo-600">✓</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-20 text-gray-400"><?php echo e(__('notifications.empty')); ?></div>
    <?php endif; ?>
</div>

<div class="mt-6"><?php echo e($notifications->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/scullyz/Desktop/RSAT_Task/rsat/resources/views/notifications/index.blade.php ENDPATH**/ ?>