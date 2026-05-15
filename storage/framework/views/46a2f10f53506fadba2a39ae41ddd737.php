<?php $__env->startSection('title', e($product->name) . ' — Sidoarjo Heritage'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50 py-8 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        
        <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1">
                <li><a href="<?php echo e(route('home')); ?>" class="hover:text-orange-600 transition-colors">Beranda</a></li>
                <li><i class="fa-solid fa-chevron-right text-xs mx-2"></i></li>
                <li><a href="<?php echo e(route('products.index')); ?>" class="hover:text-orange-600 transition-colors">Katalog</a></li>
                <li><i class="fa-solid fa-chevron-right text-xs mx-2"></i></li>
                <li><span class="text-gray-800 font-medium truncate max-w-[150px] sm:max-w-none"><?php echo e($product->name); ?></span></li>
            </ol>
        </nav>

        
        <?php if(session('success')): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6 flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-green-500"></i>
            <?php echo e(session('success')); ?>

        </div>
        <?php endif; ?>

        
        <div class="bg-white rounded-3xl p-6 md:p-10 shadow-sm border border-gray-100 mb-8">
            <div class="flex flex-col md:flex-row gap-10">

                
                <div class="w-full md:w-5/12 lg:w-1/2">
                    <div class="relative rounded-2xl overflow-hidden bg-gray-100 aspect-square group">
                        <?php if($product->is_best_seller): ?>
                            <div class="absolute top-4 left-4 bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg flex items-center gap-2 z-10">
                                <i class="fa-solid fa-fire text-yellow-300"></i> Terlaris
                            </div>
                        <?php endif; ?>
                        <img src="<?php echo e($product->image ? Storage::url($product->image) : 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?auto=format&fit=crop&w=800&q=80'); ?>"
                            alt="<?php echo e(e($product->name)); ?>"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                </div>

                
                <div class="w-full md:w-7/12 lg:w-1/2 flex flex-col">
                    <div class="mb-4">
                        <span class="text-sm font-bold text-orange-600 bg-orange-50 px-3 py-1 rounded-full uppercase tracking-wider">
                            <?php echo e($product->category->name ?? 'Produk Lokal'); ?>

                        </span>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4 tracking-tight leading-tight">
                        <?php echo e($product->name); ?>

                    </h1>

                    
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center gap-1 text-yellow-400">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i <= floor($product->rating_avg)): ?>
                                    <i class="fa-solid fa-star"></i>
                                <?php elseif($i - $product->rating_avg < 1): ?>
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                <?php else: ?>
                                    <i class="fa-regular fa-star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        <span class="text-gray-700 font-bold"><?php echo e(number_format($product->rating_avg, 1)); ?></span>
                        <div class="h-4 w-px bg-gray-300"></div>
                        <span class="text-gray-500"><strong class="text-gray-800"><?php echo e($product->rating_count); ?></strong> Ulasan</span>
                        <div class="h-4 w-px bg-gray-300 hidden sm:block"></div>
                        <span class="text-gray-500 hidden sm:block">Stok: <strong class="text-gray-800"><?php echo e($product->stock); ?></strong> pcs</span>
                    </div>

                    
                    <div class="mb-6">
                        <span class="text-4xl font-black text-orange-600 tracking-tighter">
                            Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?>

                        </span>
                        <p class="text-sm text-gray-400 mt-1">Belum termasuk ongkos kirim.</p>
                    </div>

                    
                    <p class="text-gray-600 text-base leading-relaxed mb-6">
                        <?php echo e(Str::limit($product->description, 180)); ?>

                    </p>

                    
                    <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-6">
                        <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-circle-info text-blue-500"></i> Indikator Rasa & Kesehatan
                        </h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <span class="text-xs text-gray-500 block mb-1">Tingkat Rasa (<?php echo e($product->taste_level); ?>/5)</span>
                                <div class="flex gap-1">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <div class="w-3 h-3 rounded-full <?php echo e($i <= $product->taste_level ? 'bg-orange-500' : 'bg-gray-200'); ?>"></div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 block mb-1">Cocok Untuk</span>
                                <span class="text-sm font-bold text-gray-800">
                                    <i class="fa-solid fa-user-group text-gray-400 mr-1"></i>
                                    <?php echo e($product->serving_size); ?> Orang
                                </span>
                            </div>
                            <div class="col-span-2 flex flex-wrap gap-2 mt-1">
                                <?php if($product->sugar_level === 'rendah'): ?>
                                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded border border-green-200">Rendah Gula</span>
                                <?php endif; ?>
                                <?php if($product->salt_level === 'rendah'): ?>
                                    <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded border border-blue-200">Rendah Garam</span>
                                <?php endif; ?>
                                <?php if($product->contains_seafood): ?>
                                    <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded border border-yellow-200">Mengandung Seafood</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    
                    <div class="flex flex-col sm:flex-row flex-wrap gap-3 mt-auto">
                        
                        <form action="<?php echo e(route('cart.store')); ?>" method="POST" class="flex-1 min-w-[140px]" id="formKeranjang">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" id="btnKeranjang"
                                class="w-full bg-orange-50 text-orange-600 font-bold text-sm py-3.5 rounded-xl hover:bg-orange-100 border border-orange-200 transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                                <i class="fa-solid fa-cart-plus"></i> + Keranjang
                            </button>
                        </form>

                        
                        <?php if(auth()->guard()->check()): ?>
                        <form action="<?php echo e(route('cart.buy_now')); ?>" method="POST" class="flex-1 min-w-[140px]">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit"
                                class="w-full bg-orange-600 text-white font-bold text-sm py-3.5 rounded-xl hover:bg-orange-700 shadow-lg shadow-orange-600/30 transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                                <i class="fa-solid fa-bolt"></i> Beli Sekarang
                            </button>
                        </form>
                        <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>"
                            class="flex-1 min-w-[140px] bg-orange-600 text-white font-bold text-sm py-3.5 rounded-xl hover:bg-orange-700 shadow-lg shadow-orange-600/30 transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                            <i class="fa-solid fa-bolt"></i> Beli Sekarang
                        </a>
                        <?php endif; ?>

                        
                        <button type="button" id="btnLike"
                            onclick="toggleLike(<?php echo e($product->id); ?>)"
                            class="w-full sm:w-14 shrink-0 flex items-center justify-center bg-white border-2 border-gray-200 text-gray-400 py-3.5 rounded-xl hover:text-red-500 hover:border-red-500 transition-all duration-200"
                            title="Simpan ke Favorit">
                            <i class="fa-solid fa-heart text-lg" id="iconLike"></i>
                        </button>
                    </div>

                    
                    <?php if(session('cart_success')): ?>
                    <div id="toastKeranjang"
                        class="mt-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3 text-sm font-semibold animate-fade-in">
                        <i class="fa-solid fa-circle-check text-green-500 text-base"></i>
                        <?php echo e(session('cart_success')); ?>

                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex border-b border-gray-200 overflow-x-auto" id="tabNav">
                <button onclick="switchTab('desc')" id="btnDesc"
                    class="px-6 sm:px-8 py-4 sm:py-5 text-sm md:text-base font-bold text-orange-600 border-b-2 border-orange-600 bg-orange-50/50 whitespace-nowrap transition-colors">
                    Deskripsi Lengkap
                </button>
                <button onclick="switchTab('review')" id="btnReview"
                    class="px-6 sm:px-8 py-4 sm:py-5 text-sm md:text-base font-semibold text-gray-500 hover:text-gray-800 border-b-2 border-transparent whitespace-nowrap transition-colors">
                    Ulasan Pembeli (<?php echo e($product->rating_count); ?>)
                </button>
            </div>

            <div class="p-6 md:p-10">

                
                <div id="contentDesc" class="block">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Informasi Produk</h3>
                    
                    <p class="mb-6 whitespace-pre-line text-gray-600 leading-loose"><?php echo e($product->description); ?></p>

                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg mb-6">
                        <h4 class="font-bold text-blue-800 mb-1 flex items-center gap-2">
                            <i class="fa-solid fa-bullhorn"></i> Catatan Produsen
                        </h4>
                        <p class="text-sm text-blue-700">Produk ini diproduksi segar oleh UMKM lokal Sidoarjo tanpa bahan pengawet buatan. Simpan di tempat sejuk setelah kemasan dibuka.</p>
                    </div>

                    <h4 class="text-lg font-bold text-gray-900 mb-3 mt-8">Ketahanan & Penyimpanan</h4>
                    <ul class="list-disc pl-5 space-y-2 text-gray-600">
                        <li>Suhu Ruang: Bertahan hingga <?php echo e($product->shelf_life_days); ?> hari.</li>
                        <li>Kulkas (Chiller): Bertahan lebih lama.</li>
                        <li>Hindari paparan sinar matahari langsung.</li>
                    </ul>
                </div>

                
                <div id="contentReview" class="hidden">
                    <div class="flex flex-col md:flex-row justify-between gap-6 mb-8">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Ulasan Pembeli</h3>
                            <p class="text-sm text-gray-500">Berdasarkan <?php echo e($product->rating_count); ?> ulasan terverifikasi</p>
                        </div>
                        <div class="text-left md:text-right">
                            <div class="text-4xl font-black text-gray-900">
                                <?php echo e(number_format($product->rating_avg, 1)); ?><span class="text-lg text-gray-400 font-medium">/5.0</span>
                            </div>
                            <div class="flex text-yellow-400 text-sm mt-1 justify-start md:justify-end">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="<?php echo e($i <= round($product->rating_avg) ? 'fa-solid' : 'fa-regular'); ?> fa-star"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>

                    
                    <div class="space-y-6 mb-10">
                        <?php $__empty_1 = true; $__currentLoopData = $product->testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="border-b border-gray-100 pb-6">
                            <div class="flex items-center gap-4 mb-3">
                                <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold shrink-0">
                                    <?php echo e(strtoupper(substr($testimonial->customer_name, 0, 1))); ?>

                                </div>
                                <div>
                                    
                                    <h4 class="font-bold text-gray-900 text-sm"><?php echo e(e($testimonial->customer_name)); ?></h4>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <div class="flex text-yellow-400 text-[10px]">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <i class="<?php echo e($i <= $testimonial->rating ? 'fa-solid' : 'fa-regular'); ?> fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="text-[10px] text-gray-400"><?php echo e($testimonial->created_at->diffForHumans()); ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <p class="text-sm text-gray-600 leading-relaxed"><?php echo e($testimonial->review); ?></p>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-8 text-gray-400">
                            <i class="fa-regular fa-comment-dots text-4xl mb-3 block"></i>
                            <p>Belum ada ulasan untuk produk ini. Jadilah yang pertama!</p>
                        </div>
                        <?php endif; ?>
                    </div>

                    
                    <?php if(auth()->guard()->check()): ?>
                    <div class="bg-gray-50 border border-gray-200 rounded-2xl p-8 text-center">
                        <i class="fa-solid fa-circle-info text-blue-500 text-3xl mb-4 block"></i>
                        <h4 class="font-bold text-gray-900 mb-2">Ingin memberi ulasan?</h4>
                        <p class="text-sm text-gray-500 mb-6">Ulasan hanya dapat diberikan setelah Anda membeli produk ini dan status pesanan telah selesai.</p>
                        <a href="<?php echo e(route('orders.history')); ?>" class="inline-flex items-center gap-2 bg-white border border-gray-200 px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-gray-100 transition-all">
                            <i class="fa-solid fa-bag-shopping"></i> Cek Pesanan Saya
                        </a>
                    </div>
                    <?php else: ?>
                    <div class="bg-gray-100 rounded-2xl p-8 text-center">
                        <p class="text-gray-500 text-sm">Silakan <a href="<?php echo e(route('login')); ?>" class="text-orange-600 font-bold hover:underline">Login</a> untuk memberikan ulasan.</p>
                    </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    function switchTab(tab) {
        const btnDesc      = document.getElementById('btnDesc');
        const btnReview    = document.getElementById('btnReview');
        const contentDesc  = document.getElementById('contentDesc');
        const contentReview = document.getElementById('contentReview');

        const active   = ['font-bold', 'text-orange-600', 'border-b-2', 'border-orange-600', 'bg-orange-50/50'];
        const inactive = ['font-semibold', 'text-gray-500', 'hover:text-gray-800', 'border-b-2', 'border-transparent'];

        if (tab === 'desc') {
            btnDesc.className    = 'px-6 sm:px-8 py-4 sm:py-5 text-sm md:text-base whitespace-nowrap transition-colors ' + active.join(' ');
            btnReview.className  = 'px-6 sm:px-8 py-4 sm:py-5 text-sm md:text-base whitespace-nowrap transition-colors ' + inactive.join(' ');
            contentDesc.classList.replace('hidden', 'block');
            contentReview.classList.replace('block', 'hidden');
        } else {
            btnReview.className  = 'px-6 sm:px-8 py-4 sm:py-5 text-sm md:text-base whitespace-nowrap transition-colors ' + active.join(' ');
            btnDesc.className    = 'px-6 sm:px-8 py-4 sm:py-5 text-sm md:text-base whitespace-nowrap transition-colors ' + inactive.join(' ');
            contentReview.classList.replace('hidden', 'block');
            contentDesc.classList.replace('block', 'hidden');
        }
    }

    // ============ Like / Favorit Toggle ============
    const LIKE_KEY = 'liked_products';

    function getLiked() {
        try { return JSON.parse(localStorage.getItem(LIKE_KEY) || '[]'); }
        catch(e) { return []; }
    }

    function toggleLike(productId) {
        const btn  = document.getElementById('btnLike');
        const icon = document.getElementById('iconLike');
        let liked  = getLiked();

        if (liked.includes(productId)) {
            // Hapus dari favorit
            liked = liked.filter(id => id !== productId);
            btn.classList.remove('border-red-500', 'text-red-500', 'bg-red-50');
            btn.classList.add('border-gray-200', 'text-gray-400');
            icon.classList.remove('text-red-500');
            showLikeToast('Dihapus dari favorit');
        } else {
            // Tambah ke favorit
            liked.push(productId);
            btn.classList.remove('border-gray-200', 'text-gray-400');
            btn.classList.add('border-red-500', 'text-red-500', 'bg-red-50');
            icon.classList.add('text-red-500');
            // Animasi detak jantung kecil
            icon.classList.add('scale-125');
            setTimeout(() => icon.classList.remove('scale-125'), 200);
            showLikeToast('Ditambahkan ke favorit ❤️');
        }

        localStorage.setItem(LIKE_KEY, JSON.stringify(liked));
    }

    function showLikeToast(msg) {
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-6 right-6 bg-gray-900 text-white text-sm font-semibold px-5 py-3 rounded-xl shadow-2xl z-50 transition-all duration-300 opacity-0 translate-y-2';
        toast.textContent = msg;
        document.body.appendChild(toast);
        requestAnimationFrame(() => {
            toast.classList.remove('opacity-0', 'translate-y-2');
        });
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 2500);
    }

    // Inisialisasi state like saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function () {
        const liked = getLiked();
        const btn   = document.getElementById('btnLike');
        const icon  = document.getElementById('iconLike');
        if (btn && liked.includes(<?php echo e($product->id); ?>)) {
            btn.classList.remove('border-gray-200', 'text-gray-400');
            btn.classList.add('border-red-500', 'text-red-500', 'bg-red-50');
            icon.classList.add('text-red-500');
        }

        // Auto-hide toast keranjang setelah 4 detik
        const toastKeranjang = document.getElementById('toastKeranjang');
        if (toastKeranjang) {
            setTimeout(() => {
                toastKeranjang.style.transition = 'opacity 0.5s ease';
                toastKeranjang.style.opacity = '0';
                setTimeout(() => toastKeranjang.remove(), 500);
            }, 4000);
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/products/show.blade.php ENDPATH**/ ?>