<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>"
      x-data="{
        darkMode: <?php echo e(auth()->user()->theme === 'dark' ? 'true' : 'false'); ?>,
        sidebarOpen: false
      }"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'RSAT')); ?> — <?php echo $__env->yieldContent('title', 'Dashboard'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">

    
    
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-20 bg-black/50 md:hidden"></div>

    
    <aside class="fixed inset-y-0 left-0 z-30 w-64 flex flex-col shrink-0
                  bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700
                  transition-transform duration-200 ease-in-out
                  md:relative md:translate-x-0 md:z-auto"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

        
        <div class="h-16 flex items-center justify-between px-6 border-b border-gray-200 dark:border-gray-700 shrink-0">
            <span class="text-xl font-bold text-indigo-600 dark:text-indigo-400">RSAT</span>
            <button @click="sidebarOpen = false" class="md:hidden p-1 rounded text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        
        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
            <?php
                $navLinks = [
                    ['route' => 'dashboard',         'match' => 'dashboard',       'label' => 'Dashboard',                   'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['route' => 'projects.index',    'match' => 'projects.*',       'label' => __('nav.projects'),            'icon' => 'M3 7h18M3 12h18M3 17h18'],
                    ['route' => 'my-tasks.index',    'match' => 'my-tasks.*',       'label' => __('nav.my_tasks'),            'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                    ['route' => 'notifications.index','match' => 'notifications.*', 'label' => __('nav.notifications'),       'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                    ['route' => 'settings.index',    'match' => 'settings.*',       'label' => __('nav.settings'),            'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                ];
            ?>

            <?php $__currentLoopData = $navLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($link['route'])); ?>" @click="sidebarOpen = false"
                   class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium transition
                          hover:bg-indigo-50 dark:hover:bg-gray-700
                          <?php echo e(request()->routeIs($link['match']) ? 'bg-indigo-50 dark:bg-gray-700 text-indigo-600 dark:text-indigo-400' : 'text-gray-700 dark:text-gray-300'); ?>">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($link['icon']); ?>"/>
                    </svg>
                    <span><?php echo e($link['label']); ?></span>
                    <?php if($link['route'] === 'notifications.index'): ?>
                        <span x-show="$store.notif.count > 0" x-text="$store.notif.count"
                              class="ml-auto bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 leading-none"></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        
        <div class="px-4 py-4 border-t border-gray-200 dark:border-gray-700 shrink-0">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-xs font-bold text-indigo-600 dark:text-indigo-300 shrink-0">
                    <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                </div>
                <div class="min-w-0">
                    <p class="text-sm font-medium truncate"><?php echo e(auth()->user()->name); ?></p>
                    <p class="text-xs text-gray-400"><?php echo e(auth()->user()->role); ?></p>
                </div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="text-sm text-red-500 hover:underline"><?php echo e(__('nav.logout')); ?></button>
            </form>
        </div>
    </aside>

    
    <main class="flex-1 flex flex-col overflow-hidden min-w-0">

        
        <header class="h-16 shrink-0 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700
                       flex items-center justify-between px-4 md:px-6">
            <div class="flex items-center gap-3 min-w-0">
                
                <button @click="sidebarOpen = true"
                        class="md:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-500 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-base lg:text-lg font-semibold truncate"><?php echo $__env->yieldContent('header', 'Dashboard'); ?></h1>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                
                <a href="<?php echo e(route('notifications.index')); ?>" class="relative md:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span x-show="$store.notif.count > 0"
                          class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </a>

                
                <button @click="darkMode = !darkMode; fetch('<?php echo e(route('settings.preferences')); ?>', {method:'POST', headers:{'X-CSRF-TOKEN':'<?php echo e(csrf_token()); ?>','Content-Type':'application/json'}, body: JSON.stringify({theme: darkMode ? 'dark' : 'light', language: '<?php echo e(auth()->user()->language); ?>'}) })"
                        class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-500">
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg x-show="darkMode"  class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>
        </header>

        
        <div class="flex-1 overflow-y-auto p-4 md:p-6">
            <?php if(session('success')): ?>
                <div class="mb-4 p-3 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-lg text-sm">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="mb-4 p-3 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>

        
        <nav class="md:hidden shrink-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700
                    flex items-center justify-around px-2 py-2 safe-area-inset-bottom">
            <a href="<?php echo e(route('dashboard')); ?>"
               class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-lg text-xs
                      <?php echo e(request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-400'); ?>">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>หน้าหลัก</span>
            </a>
            <a href="<?php echo e(route('projects.index')); ?>"
               class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-lg text-xs
                      <?php echo e(request()->routeIs('projects.*') ? 'text-indigo-600' : 'text-gray-400'); ?>">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
                <span>โปรเจกต์</span>
            </a>
            <a href="<?php echo e(route('my-tasks.index')); ?>"
               class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-lg text-xs
                      <?php echo e(request()->routeIs('my-tasks.*') ? 'text-indigo-600' : 'text-gray-400'); ?>">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>งานของฉัน</span>
            </a>
            <a href="<?php echo e(route('notifications.index')); ?>"
               class="relative flex flex-col items-center gap-0.5 px-3 py-1 rounded-lg text-xs
                      <?php echo e(request()->routeIs('notifications.*') ? 'text-indigo-600' : 'text-gray-400'); ?>">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span x-show="$store.notif.count > 0" class="absolute top-0 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
                <span>แจ้งเตือน</span>
            </a>
            <a href="<?php echo e(route('settings.index')); ?>"
               class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-lg text-xs
                      <?php echo e(request()->routeIs('settings.*') ? 'text-indigo-600' : 'text-gray-400'); ?>">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>ตั้งค่า</span>
            </a>
        </nav>
    </main>
</div>


<div id="idle-modal"
     class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-6 max-w-sm w-full text-center">
        <div class="w-14 h-14 bg-orange-100 dark:bg-orange-900/40 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
        </div>
        <h3 class="text-lg font-semibold mb-2">หมดเวลาใช้งาน</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">คุณไม่ได้ใช้งานระบบนานเกินไป</p>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-5">
            ระบบจะออกจากระบบใน <span id="idle-countdown" class="font-bold text-orange-600 text-lg">60</span> วินาที
        </p>
        <div class="flex gap-3">
            <button onclick="resetIdleTimer()"
                    class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition">
                ยังอยู่ ใช้งานต่อ
            </button>
            <button onclick="forceLogout()"
                    class="flex-1 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm font-semibold rounded-xl transition">
                ออกจากระบบ
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.store('notif', {
        count: 0,
        items: [],
        async poll() {
            try {
                const res = await fetch('<?php echo e(route('notifications.poll')); ?>', {
                    headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', Accept: 'application/json' }
                });
                const data = await res.json();
                this.count = data.unread_count;
                this.items = data.notifications;
            } catch {}
        }
    });
    Alpine.store('notif').poll();
    setInterval(() => Alpine.store('notif').poll(), 30000);
});
</script>

<script>
// ===== IDLE AUTO-LOGOUT =====
const IDLE_MINUTES    = 30;   // show warning after 30 min idle
const COUNTDOWN_SECS  = 60;   // then count down 60s before logout

let idleTimer, countdownTimer, countdownVal;
const modal     = document.getElementById('idle-modal');
const countEl   = document.getElementById('idle-countdown');

function resetIdleTimer() {
    clearTimeout(idleTimer);
    clearInterval(countdownTimer);
    modal.classList.add('hidden');
    countdownVal = COUNTDOWN_SECS;
    if (countEl) countEl.textContent = countdownVal;

    idleTimer = setTimeout(showIdleWarning, IDLE_MINUTES * 60 * 1000);
}

function showIdleWarning() {
    modal.classList.remove('hidden');
    countdownVal = COUNTDOWN_SECS;
    countEl.textContent = countdownVal;

    countdownTimer = setInterval(() => {
        countdownVal--;
        countEl.textContent = countdownVal;
        if (countdownVal <= 0) {
            clearInterval(countdownTimer);
            forceLogout();
        }
    }, 1000);
}

function forceLogout() {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?php echo e(route('logout')); ?>';
    const csrf = document.createElement('input');
    csrf.type  = 'hidden';
    csrf.name  = '_token';
    csrf.value = document.querySelector('meta[name="csrf-token"]').content;
    form.appendChild(csrf);
    document.body.appendChild(form);
    form.submit();
}

// Reset on any user activity
['mousemove','mousedown','keydown','touchstart','scroll','click'].forEach(evt =>
    document.addEventListener(evt, resetIdleTimer, { passive: true })
);

// Start the timer
resetIdleTimer();
</script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Users/scullyz/Desktop/RSAT_Task/rsat/resources/views/layouts/app.blade.php ENDPATH**/ ?>