<?php $__env->startSection('title', __('nav.settings')); ?>
<?php $__env->startSection('header', __('nav.settings')); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl space-y-6">

    
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <h3 class="font-semibold mb-4"><?php echo e(__('settings.profile')); ?></h3>
        <form method="POST" action="<?php echo e(route('settings.profile')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1"><?php echo e(__('settings.name')); ?></label>
                    <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>"
                           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1"><?php echo e(__('settings.email')); ?></label>
                    <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>"
                           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1"><?php echo e(__('settings.department')); ?></label>
                    <input type="text" name="department" value="<?php echo e(old('department', $user->department)); ?>"
                           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1"><?php echo e(__('settings.position')); ?></label>
                    <input type="text" name="position" value="<?php echo e(old('position', $user->position)); ?>"
                           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
            </div>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg"><?php echo e(__('common.save')); ?></button>
        </form>
    </div>

    
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <h3 class="font-semibold mb-4"><?php echo e(__('settings.password')); ?></h3>
        <form method="POST" action="<?php echo e(route('settings.password')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-medium mb-1"><?php echo e(__('settings.current_password')); ?></label>
                <input type="password" name="current_password"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1"><?php echo e(__('settings.new_password')); ?></label>
                <input type="password" name="password"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1"><?php echo e(__('settings.confirm_password')); ?></label>
                <input type="password" name="password_confirmation"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg"><?php echo e(__('settings.change_password')); ?></button>
        </form>
    </div>

    
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <h3 class="font-semibold mb-4"><?php echo e(__('settings.preferences')); ?></h3>
        <form method="POST" action="<?php echo e(route('settings.preferences')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1"><?php echo e(__('settings.theme')); ?></label>
                    <select name="theme" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="light" <?php echo e($user->theme === 'light' ? 'selected' : ''); ?>>Light</option>
                        <option value="dark"  <?php echo e($user->theme === 'dark'  ? 'selected' : ''); ?>>Dark</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1"><?php echo e(__('settings.language')); ?></label>
                    <select name="language" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="en" <?php echo e($user->language === 'en' ? 'selected' : ''); ?>>English</option>
                        <option value="th" <?php echo e($user->language === 'th' ? 'selected' : ''); ?>>ภาษาไทย</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg"><?php echo e(__('common.save')); ?></button>
        </form>
    </div>

    <?php if(auth()->user()->isManager()): ?>
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <h3 class="font-semibold mb-2"><?php echo e(__('settings.users')); ?></h3>
        <a href="<?php echo e(route('users.index')); ?>" class="text-sm text-indigo-600 hover:underline"><?php echo e(__('settings.manage_users')); ?> →</a>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/scullyz/Desktop/RSAT_Task/rsat/resources/views/settings/index.blade.php ENDPATH**/ ?>