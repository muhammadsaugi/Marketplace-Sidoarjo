<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Driver Dashboard'); ?> - Sidoarjo Heritage</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    
    <!-- Styles / Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen flex flex-col">

    
    <nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                
                
                <div class="flex items-center gap-3">
                    <a href="<?php echo e(route('driver.dashboard')); ?>" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 bg-orange-600 rounded-xl flex items-center justify-center text-white shadow-md shadow-orange-500/30 group-hover:bg-orange-700 transition-colors">
                            <i class="fa-solid fa-motorcycle text-xl"></i>
                        </div>
                        <div>
                            <span class="font-extrabold text-xl text-gray-900 tracking-tight block leading-none">Driver Panel</span>
                            <span class="text-[10px] text-gray-500 font-medium uppercase tracking-widest block mt-0.5">Sidoarjo Heritage</span>
                        </div>
                    </a>
                </div>

                
                <div class="flex items-center gap-4">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-bold text-gray-900 leading-none"><?php echo e(auth()->user()->name); ?></p>
                        <p class="text-[11px] text-gray-500 mt-1">Kurir Pengantar</p>
                    </div>
                    
                    <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center font-black text-sm ring-2 ring-white border border-orange-200">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>

                    </div>

                    
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="ml-2 border-l pl-4 border-gray-200">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-gray-500 hover:text-red-600 transition-colors" title="Keluar">
                            <i class="fa-solid fa-arrow-right-from-bracket text-xl"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </nav>

    
    <main class="flex-1 w-full">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <footer class="bg-white border-t border-gray-200 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-500">
            &copy; <?php echo e(date('Y')); ?> Sidoarjo Heritage Driver App. Hak Cipta Dilindungi.
        </div>
    </footer>

    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/layouts/driver.blade.php ENDPATH**/ ?>