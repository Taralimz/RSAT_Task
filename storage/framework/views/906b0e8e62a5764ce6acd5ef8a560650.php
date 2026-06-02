<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('header', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>


<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Active Projects</p>
        <p class="text-3xl font-bold text-indigo-600"><?php echo e($stats['projects_active']); ?></p>
        <p class="text-xs text-gray-400 mt-1">of <?php echo e($stats['projects_total']); ?> total</p>
    </div>

    
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">My Open Tasks</p>
        <p class="text-3xl font-bold text-blue-600"><?php echo e($stats['tasks_my_open']); ?></p>
        <p class="text-xs text-gray-400 mt-1">assigned to me</p>
    </div>

    
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Overdue</p>
        <p class="text-3xl font-bold <?php echo e($stats['tasks_overdue'] > 0 ? 'text-red-600' : 'text-gray-400'); ?>">
            <?php echo e($stats['tasks_overdue']); ?>

        </p>
        <p class="text-xs text-gray-400 mt-1">past due date</p>
    </div>

    
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Done This Week</p>
        <p class="text-3xl font-bold text-green-600"><?php echo e($stats['tasks_done_week']); ?></p>
        <p class="text-xs text-gray-400 mt-1">completed ≤ 7 days</p>
    </div>

</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    
    <div class="xl:col-span-2 space-y-5">

        
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <h3 class="font-semibold text-sm">My Priority Tasks</h3>
                <a href="<?php echo e(route('my-tasks.index')); ?>" class="text-xs text-indigo-600 hover:underline">View all →</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-700">
                <?php $__empty_1 = true; $__currentLoopData = $myTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('projects.tasks.show', [$task->project, $task])); ?>"
                       class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                        
                        <span class="w-2 h-2 rounded-full shrink-0
                            <?php echo e($task->is_overdue                       ? 'bg-red-500' : ''); ?>

                            <?php echo e(!$task->is_overdue && $task->status==='DOING'   ? 'bg-blue-500' : ''); ?>

                            <?php echo e(!$task->is_overdue && $task->status==='WAITING' ? 'bg-yellow-500' : ''); ?>

                            <?php echo e(!$task->is_overdue && $task->status==='TO_DO'   ? 'bg-gray-400' : ''); ?>"></span>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate"><?php echo e($task->title); ?></p>
                            <p class="text-xs text-gray-400 truncate"><?php echo e($task->project->name); ?></p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <?php if($task->is_overdue): ?>
                                <span class="text-xs font-semibold text-red-600 bg-red-50 dark:bg-red-900/30 px-1.5 py-0.5 rounded">OVERDUE</span>
                            <?php elseif($task->due_date): ?>
                                <span class="text-xs text-gray-400"><?php echo e($task->due_date->format('d M')); ?></span>
                            <?php endif; ?>
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                <?php echo e($task->priority==='URGENT' ? 'bg-red-100 text-red-700' : ''); ?>

                                <?php echo e($task->priority==='HIGH'   ? 'bg-orange-100 text-orange-700' : ''); ?>

                                <?php echo e($task->priority==='MEDIUM' ? 'bg-yellow-100 text-yellow-700' : ''); ?>

                                <?php echo e($task->priority==='LOW'    ? 'bg-gray-100 text-gray-500' : ''); ?>">
                                <?php echo e($task->priority); ?>

                            </span>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="px-5 py-10 text-center text-sm text-gray-400">🎉 No pending tasks</div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <h3 class="font-semibold text-sm">Active Projects</h3>
                <a href="<?php echo e(route('projects.index')); ?>" class="text-xs text-indigo-600 hover:underline">View all →</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-700">
                <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $pct = $project->tasks_count > 0
                            ? round($project->done_count / $project->tasks_count * 100)
                            : 0;
                    ?>
                    <div class="px-5 py-3">
                        <div class="flex items-center justify-between mb-1.5">
                            <a href="<?php echo e(route('projects.show', $project)); ?>"
                               class="text-sm font-medium hover:text-indigo-600 truncate"><?php echo e($project->name); ?></a>
                            <span class="text-xs text-gray-400 shrink-0 ml-2"><?php echo e($project->done_count); ?>/<?php echo e($project->tasks_count); ?> done</span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full transition-all
                                <?php echo e($pct >= 100 ? 'bg-green-500' : ($pct >= 50 ? 'bg-blue-500' : 'bg-indigo-400')); ?>"
                                 style="width: <?php echo e($pct); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="px-5 py-10 text-center text-sm text-gray-400">No active projects</div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    
    <div class="space-y-5">

        
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="font-semibold text-sm mb-4">My Task Status</h3>
            <?php
                $statuses = [
                    'TO_DO'   => ['label'=>'To Do',   'color'=>'bg-gray-400'],
                    'DOING'   => ['label'=>'Doing',   'color'=>'bg-blue-500'],
                    'WAITING' => ['label'=>'Waiting', 'color'=>'bg-yellow-500'],
                    'DONE'    => ['label'=>'Done',    'color'=>'bg-green-500'],
                ];
                $total = array_sum($breakdown) ?: 1;
            ?>
            <div class="space-y-2.5">
                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $count = $breakdown[$key] ?? 0; $pct = round($count/$total*100); ?>
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-600 dark:text-gray-400"><?php echo e($meta['label']); ?></span>
                            <span class="font-semibold"><?php echo e($count); ?></span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-1.5">
                            <div class="<?php echo e($meta['color']); ?> h-1.5 rounded-full" style="width:<?php echo e($pct); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <h3 class="font-semibold text-sm">Recent Activity</h3>
            </div>
            <div class="px-5 py-3 space-y-3 max-h-72 overflow-y-auto">
                <?php $__empty_1 = true; $__currentLoopData = $recentActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex gap-2.5">
                        <div class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-xs font-bold text-indigo-600 shrink-0 mt-0.5">
                            <?php echo e(strtoupper(substr($log->user->name, 0, 1))); ?>

                        </div>
                        <div class="min-w-0">
                            <p class="text-xs leading-snug">
                                <span class="font-medium"><?php echo e($log->user->name); ?></span>
                                <span class="text-gray-500"> <?php echo e($log->action); ?> </span>
                                <?php if($log->task): ?>
                                    <a href="<?php echo e(route('projects.tasks.show', [$log->task->project_id, $log->task])); ?>"
                                       class="text-indigo-600 hover:underline truncate"><?php echo e($log->task->title); ?></a>
                                <?php endif; ?>
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5"><?php echo e($log->created_at->diffForHumans()); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-xs text-gray-400 py-4 text-center">No recent activity</p>
                <?php endif; ?>
            </div>
        </div>

        <?php if(auth()->user()->isManager()): ?>
        
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="font-semibold text-sm mb-3">Team Overview</h3>
            <div class="grid grid-cols-2 gap-3">
                <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <p class="text-2xl font-bold text-indigo-600"><?php echo e($stats['users_total']); ?></p>
                    <p class="text-xs text-gray-400 mt-0.5">Members</p>
                </div>
                <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <p class="text-2xl font-bold text-blue-600"><?php echo e($stats['tasks_all_open']); ?></p>
                    <p class="text-xs text-gray-400 mt-0.5">Open Tasks</p>
                </div>
            </div>
            <a href="<?php echo e(route('users.index')); ?>"
               class="mt-3 block text-center text-xs text-indigo-600 hover:underline">Manage Users →</a>
        </div>
        <?php endif; ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/scullyz/Desktop/RSAT_Task/rsat/resources/views/dashboard.blade.php ENDPATH**/ ?>