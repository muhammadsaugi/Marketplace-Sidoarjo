<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Sidoarjo Heritage'); ?> - Oleh-oleh Khas Delta</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body class="font-sans antialiased text-gray-800 bg-gray-50 flex flex-col min-h-screen">

    
    <nav class="bg-white/90 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">

                
                <div class="flex-shrink-0 flex items-center gap-2">
                    <i class="fa-solid fa-store text-orange-600 text-xl md:text-2xl"></i>
                    <a href="<?php echo e(route('home')); ?>"
                        class="text-xl md:text-2xl font-bold text-orange-600 tracking-tight leading-none">
                        <?php echo e($siteSettings->store_name ?? 'Sidoarjo Heritage'); ?>

                    </a>
                </div>

                
                <div class="hidden md:flex items-center gap-1 lg:gap-2">
                    <a href="<?php echo e(route('home')); ?>"
                        class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-orange-600 hover:bg-orange-50 transition-all">
                        Beranda
                    </a>
                    <a href="<?php echo e(route('products.index')); ?>"
                        class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-orange-600 hover:bg-orange-50 transition-all">
                        Produk
                    </a>
                    <a href="<?php echo e(route('about')); ?>"
                        class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-orange-600 hover:bg-orange-50 transition-all">
                        Tentang Kami
                    </a>
                    <a href="<?php echo e(route('spk_buyer.index')); ?>"
                        class="flex items-center gap-1.5 px-3 py-2 rounded-full text-sm font-semibold text-orange-700 bg-orange-50 hover:bg-orange-100 transition-all">
                        <i class="fa-solid fa-wand-magic-sparkles text-xs"></i> Rekomendasi Pintar
                    </a>

                    
                    <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->role === 'buyer'): ?>
                    <a href="<?php echo e(route('orders.history')); ?>"
                        class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-orange-600 hover:bg-orange-50 transition-all">
                        Pesanan Saya
                    </a>
                    <a href="<?php echo e(route('orders.track')); ?>"
                        class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-orange-600 hover:bg-orange-50 transition-all">
                        Lacak Pesanan
                    </a>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>

                
                <div class="hidden md:flex items-center gap-3">
                    <?php $cartCount = count(session('cart', [])); ?>

                    
                    <a href="<?php echo e(route('cart.index')); ?>"
                        class="relative p-2 text-gray-500 hover:text-orange-600 transition-colors rounded-lg hover:bg-orange-50">
                        <i class="fa-solid fa-cart-shopping text-lg"></i>
                        <?php if($cartCount > 0): ?>
                        <span class="absolute top-0.5 right-0.5 bg-red-500 text-white text-[9px] font-black h-4 w-4 flex items-center justify-center rounded-full">
                            <?php echo e($cartCount > 9 ? '9+' : $cartCount); ?>

                        </span>
                        <?php endif; ?>
                    </a>

                    <?php if(auth()->guard()->check()): ?>
                    
                    <div class="relative" id="profileDropdownWrap">
                        <button onclick="toggleProfileDropdown()"
                            class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-full bg-gray-100 hover:bg-orange-100 transition-all focus:outline-none group"
                            aria-haspopup="true" aria-expanded="false" id="profileDropdownBtn">
                            
                            <div class="w-8 h-8 rounded-full bg-orange-500 text-white flex items-center justify-center font-black text-xs flex-shrink-0">
                                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>

                            </div>
                            <span class="text-sm font-semibold text-gray-700 group-hover:text-orange-700 max-w-[80px] truncate">
                                <?php echo e(strtok(auth()->user()->name, ' ')); ?>

                            </span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 group-hover:text-orange-500 transition-transform duration-200" id="profileChevron"></i>
                        </button>

                        
                        <div id="profileDropdown"
                            class="hidden absolute right-0 top-full mt-2 w-52 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50 animate-fadeIn">

                            
                            <div class="px-4 py-2 border-b border-gray-50 mb-1">
                                <p class="text-xs font-black text-gray-900 truncate"><?php echo e(auth()->user()->name); ?></p>
                                <p class="text-[10px] text-gray-400 truncate"><?php echo e(auth()->user()->email); ?></p>
                            </div>

                            <?php if(auth()->user()->role === 'buyer'): ?>
                            <a href="<?php echo e(route('profile.edit')); ?>"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors mx-1 rounded-xl">
                                <i class="fa-solid fa-user-pen w-4 text-gray-400 text-xs"></i>
                                Edit Profil
                            </a>
                            <?php endif; ?>

                            <?php if(auth()->user()->role === 'owner'): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors mx-1 rounded-xl">
                                <i class="fa-solid fa-gauge w-4 text-gray-400 text-xs"></i>
                                Dashboard Admin
                            </a>
                            <?php endif; ?>

                            <div class="border-t border-gray-100 my-1 mx-2"></div>

                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                    class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors mx-1 rounded-xl font-medium" style="width:calc(100% - 8px)">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-4 text-xs"></i>
                                    Keluar dari Akun
                                </button>
                            </form>
                        </div>
                    </div>

                    <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>"
                        class="bg-gray-900 text-white px-5 py-2 rounded-xl font-semibold hover:bg-gray-800 transition-all text-sm shadow-sm">
                        Masuk
                    </a>
                    <?php endif; ?>
                </div>

                
                <div class="flex md:hidden items-center gap-2">
                    <?php $cartCount = $cartCount ?? count(session('cart', [])); ?>
                    <a href="<?php echo e(route('cart.index')); ?>" class="relative p-2 text-gray-600">
                        <i class="fa-solid fa-cart-shopping text-lg"></i>
                        <?php if($cartCount > 0): ?>
                        <span class="absolute top-0.5 right-0.5 bg-red-500 text-white text-[9px] font-black h-4 w-4 flex items-center justify-center rounded-full">
                            <?php echo e($cartCount > 9 ? '9+' : $cartCount); ?>

                        </span>
                        <?php endif; ?>
                    </a>

                    
                    <button onclick="toggleMobileMenu()" aria-label="Buka menu"
                        class="p-2 rounded-xl text-gray-600 hover:bg-gray-100 transition-colors focus:outline-none">
                        <span id="hBars" class="block"><i class="fa-solid fa-bars text-lg"></i></span>
                        <span id="hClose" class="hidden"><i class="fa-solid fa-xmark text-lg"></i></span>
                    </button>
                </div>

            </div>
        </div>

        
        <div id="mobileMenu"
            class="md:hidden overflow-hidden max-h-0 transition-all duration-300 ease-in-out bg-white border-t border-gray-100">
            <div class="px-4 py-3 space-y-0.5">

                <a href="<?php echo e(route('home')); ?>"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                    <i class="fa-solid fa-house w-4 text-gray-400 text-xs"></i> Beranda
                </a>
                <a href="<?php echo e(route('products.index')); ?>"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                    <i class="fa-solid fa-store w-4 text-gray-400 text-xs"></i> Katalog Produk
                </a>
                <a href="<?php echo e(route('about')); ?>"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                    <i class="fa-solid fa-circle-info w-4 text-gray-400 text-xs"></i> Tentang Kami
                </a>
                <a href="<?php echo e(route('spk_buyer.index')); ?>"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-orange-600 bg-orange-50 transition-colors">
                    <i class="fa-solid fa-wand-magic-sparkles w-4 text-xs"></i> Rekomendasi Pintar AI
                </a>

                <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->role === 'buyer'): ?>
                <a href="<?php echo e(route('orders.history')); ?>"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                    <i class="fa-solid fa-bag-shopping w-4 text-gray-400 text-xs"></i> Pesanan Saya
                </a>
                <a href="<?php echo e(route('orders.track')); ?>"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                    <i class="fa-solid fa-truck-fast w-4 text-gray-400 text-xs"></i> Lacak Pesanan
                </a>
                <?php elseif(auth()->user()->role === 'owner'): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                    <i class="fa-solid fa-gauge w-4 text-gray-400 text-xs"></i> Dashboard Admin
                </a>
                <?php endif; ?>

                
                <div class="border-t border-gray-100 my-1 pt-1">
                    
                    <div class="flex items-center gap-3 px-3 py-2.5">
                        <div class="w-8 h-8 rounded-full bg-orange-500 text-white flex items-center justify-center font-black text-xs flex-shrink-0">
                            <?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>

                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-gray-900 truncate"><?php echo e(auth()->user()->name); ?></p>
                            <p class="text-[10px] text-gray-400 truncate"><?php echo e(auth()->user()->email); ?></p>
                        </div>
                    </div>

                    <?php if(auth()->user()->role === 'buyer'): ?>
                    <a href="<?php echo e(route('profile.edit')); ?>"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                        <i class="fa-solid fa-user-pen w-4 text-gray-400 text-xs"></i> Edit Profil
                    </a>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition-colors">
                            <i class="fa-solid fa-arrow-right-from-bracket w-4 text-xs"></i> Keluar dari Akun
                        </button>
                    </form>
                </div>

                <?php else: ?>
                <div class="border-t border-gray-100 my-1 pt-2 space-y-2">
                    <a href="<?php echo e(route('login')); ?>"
                        class="flex items-center justify-center gap-2 px-4 py-2.5 bg-gray-900 text-white rounded-xl font-bold text-sm hover:bg-black transition-colors">
                        <i class="fa-solid fa-right-to-bracket text-xs"></i> Masuk ke Akun
                    </a>
                    <a href="<?php echo e(route('register')); ?>"
                        class="flex items-center justify-center gap-2 px-4 py-2.5 bg-orange-50 text-orange-700 rounded-xl font-bold text-sm hover:bg-orange-100 transition-colors border border-orange-200">
                        <i class="fa-solid fa-user-plus text-xs"></i> Daftar Sekarang
                    </a>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </nav>

    
    <main class="flex-grow">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <?php if(session('success')): ?>
                <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl relative mb-4 flex items-center gap-3 animate-fadeIn">
                    <i class="fa-solid fa-circle-check"></i>
                    <span class="text-sm font-medium"><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl relative mb-4 flex items-center gap-3 animate-fadeIn">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span class="text-sm font-medium"><?php echo e(session('error')); ?></span>
                </div>
            <?php endif; ?>

            <?php if(session('info')): ?>
                <div class="bg-blue-100 border border-blue-200 text-blue-700 px-4 py-3 rounded-xl relative mb-4 flex items-center gap-3 animate-fadeIn">
                    <i class="fa-solid fa-circle-info"></i>
                    <span class="text-sm font-medium"><?php echo e(session('info')); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <footer class="bg-gray-900 text-white pt-14 pb-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10 mb-10">
                <div class="col-span-1 sm:col-span-2">
                    <div class="flex items-center gap-2 mb-4">
                        <i class="fa-solid fa-store text-orange-500 text-2xl"></i>
                        <span class="text-2xl font-bold text-white tracking-tight"><?php echo e($siteSettings->store_name ?? 'Sidoarjo Heritage'); ?></span>
                    </div>
                    <p class="text-gray-400 leading-relaxed max-w-sm mb-6 text-sm"><?php echo e($siteSettings->store_description ?? 'Mendukung Transformasi Digital UMKM Sidoarjo.'); ?></p>
                    <div class="flex gap-3">
                        <a href="<?php echo e($siteSettings->instagram_url ?? '#'); ?>" target="_blank" class="h-9 w-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-orange-600 transition-colors text-sm"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://wa.me/<?php echo e($siteSettings->store_phone ?? ''); ?>" target="_blank" class="h-9 w-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-orange-600 transition-colors text-sm"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>
                <div>
                    <h3 class="text-sm font-bold mb-4 text-white border-b border-gray-800 pb-2">Menu Cepat</h3>
                    <ul class="space-y-2.5">
                        <li><a href="<?php echo e(route('home')); ?>" class="text-gray-400 hover:text-orange-500 transition-colors text-sm"><i class="fa-solid fa-chevron-right text-[9px] mr-2"></i>Beranda</a></li>
                        <li><a href="<?php echo e(route('products.index')); ?>" class="text-gray-400 hover:text-orange-500 transition-colors text-sm"><i class="fa-solid fa-chevron-right text-[9px] mr-2"></i>Katalog Produk</a></li>
                        <li><a href="<?php echo e(route('about')); ?>" class="text-gray-400 hover:text-orange-500 transition-colors text-sm"><i class="fa-solid fa-chevron-right text-[9px] mr-2"></i>Tentang Kami</a></li>
                        <li><a href="<?php echo e(route('spk_buyer.index')); ?>" class="text-gray-400 hover:text-orange-500 transition-colors text-sm"><i class="fa-solid fa-chevron-right text-[9px] mr-2"></i>Rekomendasi AI</a></li>
                        <li><a href="<?php echo e(route('orders.track')); ?>" class="text-gray-400 hover:text-orange-500 transition-colors text-sm"><i class="fa-solid fa-chevron-right text-[9px] mr-2"></i>Lacak Pesanan</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-bold mb-4 text-white border-b border-gray-800 pb-2">Hubungi Kami</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3 text-gray-400 text-sm"><i class="fa-solid fa-location-dot mt-0.5 text-orange-500 flex-shrink-0"></i><span><?php echo e($siteSettings->store_address ?? 'Sidoarjo, Jawa Timur'); ?></span></li>
                        <li class="flex items-center gap-3 text-gray-400 text-sm"><i class="fa-solid fa-phone text-orange-500 flex-shrink-0"></i><span><?php echo e($siteSettings->store_phone ?? '-'); ?></span></li>
                        <li class="flex items-center gap-3 text-gray-400 text-sm"><i class="fa-solid fa-envelope text-orange-500 flex-shrink-0"></i><span><?php echo e($siteSettings->store_email ?? '-'); ?></span></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-6 flex flex-col sm:flex-row justify-between items-center gap-3">
                <p class="text-gray-500 text-xs">&copy; <?php echo e(date('Y')); ?> Sidoarjo Heritage. Seluruh hak cipta dilindungi.</p>
                <p class="text-gray-500 text-xs flex items-center gap-1">Dibuat dengan <i class="fa-solid fa-heart text-red-500 text-[10px]"></i> untuk UMKM Sidoarjo.</p>
            </div>
        </div>
    </footer>

    
    <script>
        // ======== MOBILE HAMBURGER MENU ========
        const mobileMenu = document.getElementById('mobileMenu');
        const hBars = document.getElementById('hBars');
        const hClose = document.getElementById('hClose');
        let mobileOpen = false;

        function toggleMobileMenu() {
            mobileOpen ? closeMobileMenu() : openMobileMenu();
        }

        function openMobileMenu() {
            mobileOpen = true;
            mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
            hBars.classList.add('hidden');
            hClose.classList.remove('hidden');
        }

        function closeMobileMenu() {
            mobileOpen = false;
            mobileMenu.style.maxHeight = '0';
            hBars.classList.remove('hidden');
            hClose.classList.add('hidden');
        }

        // ======== PROFILE DROPDOWN ========
        const profileDropdown = document.getElementById('profileDropdown');
        const profileChevron = document.getElementById('profileChevron');
        let dropOpen = false;

        function toggleProfileDropdown() {
            dropOpen ? closeProfileDropdown() : openProfileDropdown();
        }

        function openProfileDropdown() {
            dropOpen = true;
            if (profileDropdown) profileDropdown.classList.remove('hidden');
            if (profileChevron) profileChevron.style.transform = 'rotate(180deg)';
        }

        function closeProfileDropdown() {
            dropOpen = false;
            if (profileDropdown) profileDropdown.classList.add('hidden');
            if (profileChevron) profileChevron.style.transform = '';
        }

        // Klik di luar dropdown → tutup
        document.addEventListener('click', (e) => {
            const wrap = document.getElementById('profileDropdownWrap');
            if (wrap && !wrap.contains(e.target) && dropOpen) closeProfileDropdown();
        });

        // Tutup menu jika resize ke desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768 && mobileOpen) closeMobileMenu();
        });

        // Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (mobileOpen) closeMobileMenu();
                if (dropOpen) closeProfileDropdown();
            }
        });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/layouts/app.blade.php ENDPATH**/ ?>