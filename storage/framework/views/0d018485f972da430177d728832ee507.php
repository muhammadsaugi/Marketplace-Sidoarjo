<?php $__env->startSection('title', 'Daftar Akun Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex flex-col md:flex-row-reverse bg-white md:h-screen md:overflow-hidden">
    <!-- Kanan (Reversed): Area Form Register -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 md:p-12 lg:p-16 bg-white overflow-y-auto">
        <div class="w-full max-w-md">
            <!-- Header Form -->
            <div class="mb-8 text-center md:text-left">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Mulai Petualangan Rasa!</h1>
                <p class="text-gray-500">Buat akun untuk melacak pesanan dan mendapatkan rekomendasi oleh-oleh personal dari AI kami.</p>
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

            <!-- Form Register E-Commerce Premium -->
            <form method="POST" action="<?php echo e(route('register.process')); ?>" class="space-y-5">
                <?php echo csrf_field(); ?>

                <!-- Input Nama Lengkap -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-regular fa-user"></i>
                        </div>
                        <input type="text" name="name" id="name" value="<?php echo e(old('name')); ?>" required autofocus
                            class="block w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                            placeholder="Nama Lengkap Anda">
                    </div>
                </div>

                <!-- Input Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <input type="email" name="email" id="email" value="<?php echo e(old('email')); ?>" required
                            class="block w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                            placeholder="nama@email.com">
                    </div>
                </div>

                <!-- Input No WA/Phone -->
                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor WhatsApp</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <input type="text" name="phone" id="phone" value="<?php echo e(old('phone')); ?>" required
                            class="block w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                            placeholder="081234567890">
                    </div>
                </div>

                <!-- Input Password & Confirm (Grid) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="fa-solid fa-lock text-xs"></i>
                            </div>
                            <input type="password" name="password" id="password" required
                                class="block w-full pl-9 pr-3 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                                placeholder="Min. 8 Karakter">
                        </div>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">Ulangi Sandi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="fa-solid fa-check-double text-xs"></i>
                            </div>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                class="block w-full pl-9 pr-3 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                                placeholder="Ulangi Sandi">
                        </div>
                    </div>
                </div>

                <!-- Terms -->
                <div class="flex items-start mt-2">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                            class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded cursor-pointer transition-colors">
                    </div>
                    <div class="ml-2 text-sm">
                        <label for="terms" class="font-medium text-gray-600 cursor-pointer">
                            Saya setuju dengan <a href="#" class="text-orange-600 hover:underline">Syarat & Ketentuan</a> serta <a href="#" class="text-orange-600 hover:underline">Kebijakan Privasi</a> Sidoarjo Heritage.
                        </label>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <button type="submit"
                    class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-gray-900 hover:bg-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-all transform active:scale-[0.98] mt-4">
                    Buat Akun Sekarang
                </button>
            </form>

            <!-- Link Login -->
            <p class="mt-8 text-center text-sm text-gray-600">
                Sudah memiliki akun?
                <a href="<?php echo e(route('login')); ?>" class="font-bold text-orange-600 hover:text-orange-700 transition-colors">Masuk di sini</a>
            </p>
        </div>
    </div>

    <!-- Kiri (Reversed): Area Gambar -->
    <div class="hidden md:flex md:w-1/2 relative bg-orange-600 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-orange-500 to-orange-700 opacity-90 z-10"></div>

        <!-- Ornamen Pola Batik/Tradisional (Placeholder dengan SVG) -->
        <div class="absolute inset-0 z-10 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="pattern" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M0 40L40 0H20L0 20M40 40V20L20 40" fill="currentColor"></path>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#pattern)"></rect>
            </svg>
        </div>

        <!-- Gambar Latar Belakang -->
        <img src="https://images.unsplash.com/photo-1577906096429-f73c2c312435?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
            alt="Camilan Tradisional" class="absolute inset-0 w-full h-full object-cover mix-blend-overlay">

        <!-- Copywriting di tengah -->
        <div class="absolute inset-0 flex flex-col justify-center items-center text-center p-12 z-20">
            <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-8 border border-white/30 shadow-2xl">
                <i class="fa-solid fa-gift text-white text-4xl"></i>
            </div>
            <h2 class="text-4xl font-extrabold text-white mb-4 tracking-tight">Kado Terbaik <br> Dari Sidoarjo</h2>
            <p class="text-orange-100 text-lg leading-relaxed max-w-md">
                Jadilah bagian dari perjalanan kami melestarikan resep kuno dan memajukan perekonomian pengrajin lokal melalui transaksi digital.
            </p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/auth/register.blade.php ENDPATH**/ ?>