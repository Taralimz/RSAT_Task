<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name', 'RSAT')); ?> — เข้าสู่ระบบ</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 to-gray-100 p-4">

<div class="w-full max-w-md">

    
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-600 rounded-2xl shadow-lg mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">RSAT</h1>
        <p class="text-sm text-gray-500 mt-1">Resource & Staff Assignment Tracker</p>
    </div>

    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8"
         x-data="{ showPass: false }">

        
        <?php if(session('status')): ?>
            <div class="mb-5 flex items-center gap-2 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

        
        <?php if($errors->any()): ?>
            <div class="mb-5 flex items-start gap-2 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                <div>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5">
            <?php echo csrf_field(); ?>

            
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                    อีเมล
                </label>
                <input id="email" type="email" name="email"
                       value="<?php echo e(old('email')); ?>"
                       autocomplete="email" autofocus required
                       class="w-full px-3.5 py-2.5 rounded-xl border
                              <?php echo e($errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-300'); ?>

                              text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:outline-none transition">
            </div>

            
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">
                    รหัสผ่าน
                </label>
                <div class="relative">
                    <input id="password" :type="showPass ? 'text' : 'password'"
                           name="password"
                           autocomplete="current-password" required
                           class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-gray-300
                                  text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:outline-none transition">
                    <button type="button" @click="showPass = !showPass"
                            class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600">
                        <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
            </div>

            
            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                <input id="remember" type="checkbox" name="remember"
                       class="w-4 h-4 rounded text-indigo-600 border-gray-300 focus:ring-indigo-500 cursor-pointer">
                <span class="text-sm text-gray-600">จดจำฉันไว้ 30 วัน</span>
            </label>

            
            <button type="submit"
                    class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800
                           text-white font-semibold text-sm rounded-xl shadow-sm
                           focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                           transition-colors duration-150">
                เข้าสู่ระบบ
            </button>
        </form>
    </div>

</div>

</body>
</html>
<?php /**PATH /Users/scullyz/Desktop/RSAT_Task/rsat/resources/views/auth/login.blade.php ENDPATH**/ ?>