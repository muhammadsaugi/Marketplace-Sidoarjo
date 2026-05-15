<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>
    <!-- 1. Hero Banner Section -->
    <section class="relative bg-gradient-to-r from-orange-600 to-orange-500 overflow-hidden">
        <!-- Dekorasi Background -->
        <div class="absolute inset-0 opacity-10">
            <svg class="absolute left-0 top-0 h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <polygon fill="currentColor" points="0,100 100,0 100,100"/>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="pt-20 pb-24 md:pt-28 md:pb-32 flex flex-col md:flex-row items-center gap-12">
                <!-- Teks Copywriting -->
                <div class="md:w-1/2 text-center md:text-left">
                    <span class="inline-block py-1 px-3 rounded-full bg-orange-800/30 text-white text-sm font-semibold mb-4 backdrop-blur-sm border border-orange-400/50">
                        100% Produk UMKM Asli Sidoarjo
                    </span>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6 tracking-tight">
                        Rasa Otentik <br> Dari Pesisir Delta
                    </h1>
                    <p class="text-orange-100 text-lg md:text-xl mb-8 max-w-lg mx-auto md:mx-0 leading-relaxed">
                        Temukan berbagai pilihan oleh-oleh khas Sidoarjo kualitas premium. Dari Bandeng Asap legendaris hingga Petis Udang yang menggugah selera.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <a href="<?php echo e(route('products.index')); ?>" class="bg-white text-orange-600 px-8 py-3.5 rounded-xl font-bold hover:bg-gray-50 transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                            <i class="fa-solid fa-bag-shopping"></i> Belanja Sekarang
                        </a>
                        <a href="<?php echo e(route('spk_buyer.index')); ?>" class="bg-orange-700/50 text-white border border-orange-400 px-8 py-3.5 rounded-xl font-bold hover:bg-orange-700 transition-all backdrop-blur-sm flex items-center justify-center gap-2">
                            <i class="fa-solid fa-wand-magic-sparkles text-yellow-300"></i> Rekomendasi Pintar
                        </a>
                    </div>
                </div>

                <!-- Gambar Hero Dummy -->
                <div class="md:w-1/2 flex justify-center mt-10 md:mt-0">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-white/20 rounded-full blur-2xl"></div>
                        <img src="https://via.placeholder.com/600x500.png/fff/f97316?text=Foto+Oleh-oleh" alt="Oleh-oleh Sidoarjo" class="relative z-10 w-full max-w-md rounded-2xl shadow-2xl transform hover:scale-105 transition-transform duration-500 object-cover border-4 border-white/20">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Kategori Cepat (E-commerce Style) -->
    <section class="py-12 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6 text-center">Kategori Pilihan</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('products.index', ['category' => $cat->id])); ?>" class="group flex flex-col items-center p-6 bg-gray-50 rounded-2xl hover:bg-orange-50 hover:shadow-md transition-all border border-gray-100">
                    <div class="w-16 h-16 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="fa-solid <?php echo e($cat->icon ?? 'fa-box'); ?>"></i>
                    </div>
                    <span class="font-medium text-gray-800 group-hover:text-orange-600"><?php echo e($cat->name); ?></span>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- 3. Fitur Inovasi SPK Banner -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-900 rounded-3xl overflow-hidden shadow-2xl relative">
                <div class="absolute inset-0 opacity-20">
                    <!-- Ornamen -->
                    <div class="absolute -top-24 -right-24 w-96 h-96 bg-orange-500 rounded-full mix-blend-multiply filter blur-3xl"></div>
                </div>
                <div class="relative p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="md:w-2/3">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-orange-600 text-white text-xs font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">Inovasi Digital</span>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Bingung Pilih Oleh-oleh?</h2>
                        <p class="text-gray-300 text-lg leading-relaxed">
                            Coba sistem Rekomendasi Pintar kami. Cukup jawab 4 pertanyaan singkat mengenai selera, kesehatan (level gula/garam), dan porsi, sistem AI kami akan memilihkan oleh-oleh terbaik khusus untuk Anda.
                        </p>
                    </div>
                    <div class="md:w-1/3 flex justify-center md:justify-end">
                        <a href="<?php echo e(route('spk_buyer.index')); ?>" class="group relative inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-white transition-all duration-200 bg-orange-600 border border-transparent rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-600 hover:bg-orange-500 w-full sm:w-auto text-center">
                            Mulai Kuis Cepat
                            <i class="fa-solid fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Section Produk Terlaris (Best Seller) -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Terlaris Bulan Ini</h2>
                    <p class="text-gray-500">Produk otentik yang paling sering dibeli oleh pelanggan kami.</p>
                </div>
                <a href="<?php echo e(route('products.index')); ?>" class="hidden sm:flex text-orange-600 font-semibold hover:text-orange-700 items-center gap-1">
                    Lihat Semua <i class="fa-solid fa-arrow-right text-sm"></i>
                </a>
            </div>

            <!-- Grid Produk ala E-Commerce -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <?php $__currentLoopData = $bestSellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col h-full group">
                    
                    <div class="relative overflow-hidden aspect-square bg-gray-100">
                        <img src="<?php echo e($product->image ? Storage::url($product->image) : 'https://via.placeholder.com/300'); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded shadow-sm flex items-center gap-1">
                            <i class="fa-solid fa-fire text-yellow-300"></i> Laris
                        </div>
                    </div>
                    
                    <div class="p-5 flex flex-col flex-grow">
                        <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="text-lg font-bold text-gray-900 mb-1 hover:text-orange-600 line-clamp-2"><?php echo e($product->name); ?></a>
                        
                        <div class="flex items-center gap-1 mb-3">
                            <div class="text-yellow-400 text-xs">
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700"><?php echo e(number_format($product->rating_avg, 1)); ?></span>
                            <span class="text-xs text-gray-400">(<?php echo e($product->rating_count); ?> ulasan)</span>
                        </div>
                        
                        <!-- Harga (Di bawah untuk fill ruang) -->
                        <div class="mt-auto pt-4 flex items-center justify-between">
                            <span class="text-xl font-extrabold text-orange-600">Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                            <!-- Tombol Keranjang -->
                            <form action="#" method="POST" class="m-0">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                <button type="submit" class="h-10 w-10 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center hover:bg-orange-600 hover:text-white transition-colors" title="Tambah ke Keranjang">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <!-- Tombol Mobile Lihat Semua -->
            <div class="mt-8 text-center sm:hidden">
                <a href="<?php echo e(route('products.index')); ?>" class="inline-block px-6 py-3 border-2 border-orange-600 text-orange-600 font-bold rounded-xl hover:bg-orange-600 hover:text-white transition-colors">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
    </section>

    <!-- 5. Value Proposition (Trust Badges) -->
    <section class="py-16 bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="p-6">
                    <div class="w-16 h-16 mx-auto bg-green-100 text-green-600 rounded-full flex items-center justify-center text-2xl mb-4">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Kualitas Terjamin</h3>
                    <p class="text-gray-500">Semua produk lolos kurasi ketat untuk memastikan rasa otentik dan ketahanan.</p>
                </div>
                <div class="p-6">
                    <div class="w-16 h-16 mx-auto bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl mb-4">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Pengiriman Cepat & Aman</h3>
                    <p class="text-gray-500">Dikemas dengan standar tinggi (vakum/bubble wrap) agar aman sampai tujuan.</p>
                </div>
                <div class="p-6">
                    <div class="w-16 h-16 mx-auto bg-purple-100 text-purple-600 rounded-full flex items-center justify-center text-2xl mb-4">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Dukungan UMKM</h3>
                    <p class="text-gray-500">Setiap pembelian Anda langsung berkontribusi memajukan pengrajin lokal Sidoarjo.</p>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/welcome.blade.php ENDPATH**/ ?>