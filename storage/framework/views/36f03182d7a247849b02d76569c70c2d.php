<?php $__env->startSection('title', 'Katalog Produk'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        
        <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1">
                <li><a href="<?php echo e(route('home')); ?>" class="hover:text-orange-600 transition-colors">Beranda</a></li>
                <li><i class="fa-solid fa-chevron-right text-xs mx-2"></i></li>
                <li><span class="text-gray-800 font-medium">Katalog Produk</span></li>
            </ol>
        </nav>

        
        <form action="<?php echo e(route('products.index')); ?>" method="GET" id="filterForm">

            
            <div class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-1">Eksplorasi Oleh-oleh</h1>
                    <p class="text-gray-500">Menampilkan <strong class="text-gray-800"><?php echo e($products->total()); ?></strong> produk UMKM asli pesisir Sidoarjo.</p>
                </div>
                <div class="w-full md:w-1/3 relative">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                        placeholder="Cari bandeng, petis..."
                        class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gray-50 text-sm transition-all">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">

                
                <aside class="w-full lg:w-1/4">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-28">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-filter text-orange-500"></i> Saring Berdasarkan
                        </h2>
                        <hr class="border-gray-100 mb-6">

                        
                        <div class="mb-8">
                            <h3 class="font-semibold text-gray-800 mb-4">Kategori</h3>
                            <ul class="space-y-3">
                                <li>
                                    <label class="flex items-center cursor-pointer group">
                                        <input type="radio" name="category_id" value=""
                                            <?php echo e(!request('category_id') ? 'checked' : ''); ?>

                                            class="w-4 h-4 text-orange-600 border-gray-300 focus:ring-orange-500 cursor-pointer">
                                        <span class="ml-3 text-sm text-gray-600 group-hover:text-orange-600 transition-colors">Semua Kategori</span>
                                    </label>
                                </li>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <label class="flex items-center cursor-pointer group">
                                        <input type="radio" name="category_id" value="<?php echo e($cat->id); ?>"
                                            <?php echo e(request('category_id') == $cat->id ? 'checked' : ''); ?>

                                            class="w-4 h-4 text-orange-600 border-gray-300 focus:ring-orange-500 cursor-pointer">
                                        <span class="ml-3 text-sm text-gray-600 group-hover:text-orange-600 transition-colors"><?php echo e($cat->name); ?></span>
                                    </label>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>

                        
                        <div class="mb-6">
                            <h3 class="font-semibold text-gray-800 mb-4">Rentang Harga</h3>
                            <div class="flex items-center gap-2">
                                <div class="relative w-full">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs text-gray-500">Rp</span>
                                    <input type="number" name="min_price" value="<?php echo e(request('min_price')); ?>"
                                        placeholder="Min" min="0"
                                        class="w-full pl-8 pr-2 py-2 border border-gray-200 rounded-lg text-sm focus:ring-orange-500 focus:border-orange-500">
                                </div>
                                <span class="text-gray-400 shrink-0">—</span>
                                <div class="relative w-full">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs text-gray-500">Rp</span>
                                    <input type="number" name="max_price" value="<?php echo e(request('max_price')); ?>"
                                        placeholder="Max" min="0"
                                        class="w-full pl-8 pr-2 py-2 border border-gray-200 rounded-lg text-sm focus:ring-orange-500 focus:border-orange-500">
                                </div>
                            </div>
                        </div>

                        
                        <button type="submit" class="w-full bg-orange-600 text-white font-bold py-2.5 rounded-xl hover:bg-orange-700 transition-colors mb-2">
                            Terapkan Filter
                        </button>
                        <?php if(request()->anyFilled(['search', 'category_id', 'min_price', 'max_price', 'sort'])): ?>
                        <a href="<?php echo e(route('products.index')); ?>" class="block text-center text-sm text-gray-400 hover:text-red-500 font-medium mt-1 transition-colors">
                            <i class="fa-solid fa-xmark mr-1"></i> Hapus Semua Filter
                        </a>
                        <?php endif; ?>
                    </div>
                </aside>

                
                <main class="w-full lg:w-3/4">

                    
                    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 mb-6 flex flex-wrap justify-between items-center gap-4">
                        <span class="text-sm text-gray-500">
                            Halaman <strong class="text-gray-800"><?php echo e($products->currentPage()); ?></strong>
                            dari <strong class="text-gray-800"><?php echo e($products->lastPage()); ?></strong>
                        </span>
                        <div class="flex items-center gap-3">
                            <label for="sort" class="text-sm text-gray-600 font-medium">Urutkan:</label>
                            <select id="sort" name="sort" onchange="this.form.submit()"
                                class="border-gray-200 rounded-lg text-sm focus:ring-orange-500 focus:border-orange-500 py-2 pl-3 pr-8 cursor-pointer">
                                <option value="latest"     <?php echo e(request('sort','latest') == 'latest'     ? 'selected' : ''); ?>>Terbaru</option>
                                <option value="price_asc"  <?php echo e(request('sort') == 'price_asc'  ? 'selected' : ''); ?>>Harga: Rendah → Tinggi</option>
                                <option value="price_desc" <?php echo e(request('sort') == 'price_desc' ? 'selected' : ''); ?>>Harga: Tinggi → Rendah</option>
                                <option value="rating"     <?php echo e(request('sort') == 'rating'     ? 'selected' : ''); ?>>Rating Tertinggi</option>
                            </select>
                        </div>
                    </div>

                    
                    <?php if($products->isEmpty()): ?>
                        <div class="bg-white rounded-2xl p-16 text-center border border-gray-100">
                            <i class="fa-solid fa-box-open text-5xl text-gray-300 mb-4 block"></i>
                            <h3 class="text-lg font-bold text-gray-600 mb-2">Produk Tidak Ditemukan</h3>
                            <p class="text-gray-400 text-sm">Coba ubah kata kunci atau hapus filter yang aktif.</p>
                        </div>
                    <?php else: ?>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col group relative">
                            <?php if($product->is_best_seller): ?>
                                <div class="absolute top-3 left-3 bg-red-500 text-white text-[10px] sm:text-xs font-bold px-2 py-1 rounded shadow-sm flex items-center gap-1 z-10">
                                    <i class="fa-solid fa-fire text-yellow-300"></i> Laris
                                </div>
                            <?php endif; ?>

                            <a href="<?php echo e(route('products.show', $product->id)); ?>" class="relative overflow-hidden aspect-square bg-gray-100 block">
                                <img src="<?php echo e($product->image ? Storage::url($product->image) : 'https://via.placeholder.com/300'); ?>"
                                    alt="<?php echo e(e($product->name)); ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </a>

                            <div class="p-4 sm:p-5 flex flex-col flex-grow">
                                <a href="<?php echo e(route('products.show', $product->id)); ?>"
                                    class="text-sm sm:text-base font-bold text-gray-900 mb-1 hover:text-orange-600 line-clamp-2 transition-colors">
                                    <?php echo e($product->name); ?>

                                </a>
                                <span class="text-xs text-orange-500 font-medium mb-2"><?php echo e($product->category->name ?? ''); ?></span>

                                <div class="flex items-center gap-1 mb-3">
                                    <i class="fa-solid fa-star text-yellow-400 text-xs"></i>
                                    <span class="text-xs font-medium text-gray-700"><?php echo e(number_format($product->rating_avg, 1)); ?></span>
                                    <span class="text-[10px] text-gray-400">(<?php echo e($product->rating_count); ?>)</span>
                                </div>

                                <div class="mt-auto pt-3 border-t border-gray-50 flex items-center justify-between">
                                    <span class="text-base sm:text-xl font-extrabold text-orange-600 tracking-tight">
                                        Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?>

                                    </span>
                                    <a href="<?php echo e(route('products.show', $product->id)); ?>"
                                        class="h-8 w-8 sm:h-10 sm:w-10 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center hover:bg-orange-600 hover:text-white transition-colors"
                                        title="Lihat Detail">
                                        <i class="fa-solid fa-arrow-right text-sm"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="mt-10 flex justify-center">
                        <?php echo e($products->links()); ?>

                    </div>
                    <?php endif; ?>

                </main>
            </div>
        </form>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/products/index.blade.php ENDPATH**/ ?>