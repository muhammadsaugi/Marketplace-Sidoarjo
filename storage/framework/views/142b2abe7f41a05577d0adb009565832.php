<?php $__env->startSection('title', 'Masuk Akun'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex flex-col md:flex-row bg-white md:h-screen md:overflow-hidden">
    <!-- Kiri: Area Form Login -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 md:p-16 lg:p-24 bg-white md:overflow-y-auto">
        <div class="w-full max-w-md">
            <!-- Header Form -->
            <div class="mb-10 text-center md:text-left">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang Kembali!</h1>
                <p class="text-gray-500">Silakan masuk ke akun Anda untuk melanjutkan belanja oleh-oleh otentik Sidoarjo.</p>
            </div>

            <!-- Menampilkan Error jika ada -->
            <?php if($errors->any()): ?>
            <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 flex items-start gap-3 border border-red-100">
                <i class="fa-solid fa-circle-exclamation mt-1"></i>
                <ul class="text-sm">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Form Login E-Commerce Premium -->
            <form method="POST" action="<?php echo e(route('login.process')); ?>" class="space-y-6">
                <!-- Proteksi Keamanan CSRF (Aturan Ke-2) -->
                <?php echo csrf_field(); ?>

                <!-- Input Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <input type="email" name="email" id="email" value="<?php echo e(old('email')); ?>" required autofocus
                            class="block w-full pl-11 pr-4 py-3.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                            placeholder="nama@email.com">
                    </div>
                </div>

                <!-- Input Password -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-semibold text-gray-700">Kata Sandi</label>
                        <a href="#" class="text-sm font-medium text-orange-600 hover:text-orange-700 transition-colors">Lupa sandi?</a>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <input type="password" name="password" id="password" required
                            class="block w-full pl-11 pr-12 py-3.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                            placeholder="••••••••">
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded cursor-pointer transition-colors">
                    <label for="remember_me" class="ml-2 block text-sm text-gray-600 cursor-pointer">
                        Ingat Saya
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button type="submit"
                    class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-all transform active:scale-[0.98]">
                    Masuk Sekarang
                </button>
            </form>

            <!-- Divider -->
            <div class="mt-8 flex items-center">
                <div class="w-full border-t border-gray-200"></div>
                <div class="px-4 text-sm text-gray-400 font-medium">ATAU</div>
                <div class="w-full border-t border-gray-200"></div>
            </div>

            <!-- Google OAuth Button -->
            <div class="mt-8">
                <a href="#" class="w-full flex items-center justify-center gap-3 py-3.5 px-4 border border-gray-200 rounded-xl shadow-sm text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-300 transition-all">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5" alt="Google Logo">
                    Lanjutkan dengan Google
                </a>
            </div>

            <!-- Link Register -->
            <p class="mt-8 text-center text-sm text-gray-600">
                Belum punya akun?
                <a href="<?php echo e(route('register')); ?>" class="font-bold text-orange-600 hover:text-orange-700 transition-colors">Daftar di sini</a>
            </p>
        </div>
    </div>

    <!-- Kanan: Area Gambar (Split Screen E-Commerce Style) -->
    <div class="hidden md:flex md:w-1/2 relative bg-gray-900 overflow-hidden">
        <!-- Overlay Gradasi Gelap -->
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent z-10"></div>

        <!-- Gambar Latar (Oleh-oleh khas Sidoarjo) -->
        <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
            alt="Makanan Khas" class="absolute inset-0 w-full h-full object-cover">

        <!-- Copywriting di atas gambar -->
        <div class="absolute bottom-0 left-0 right-0 p-12 z-20">
            <h2 class="text-3xl font-bold text-white mb-4">Mendukung UMKM Lokal Delta</h2>
            <p class="text-gray-300 text-lg leading-relaxed mb-6">Setiap transaksi Anda di Sidoarjo Heritage memberikan senyuman bagi para pengrajin oleh-oleh lokal kami. Kami mengurasi rasa terbaik hanya untuk Anda.</p>

            <!-- Trust Badge Mini -->
            <div class="flex gap-4">
                <div class="flex items-center gap-2 text-white text-sm bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm border border-white/20">
                    <i class="fa-solid fa-check-circle text-green-400"></i> Terverifikasi
                </div>
                <div class="flex items-center gap-2 text-white text-sm bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm border border-white/20">
                    <i class="fa-solid fa-shield-halved text-blue-400"></i> Aman & Nyaman
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/auth/login.blade.php ENDPATH**/ ?>