<?php $__env->startSection('title', 'Manajemen Produk'); ?>
<?php $__env->startSection('header', 'Katalog & Inventaris'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Daftar Produk</h2>
            <p class="text-xs text-gray-400 font-medium uppercase tracking-widest mt-1">Total <?php echo e($products->total()); ?> Item Terdaftar</p>
        </div>
        <a href="<?php echo e(route('admin.products.create')); ?>" class="bg-orange-600 text-white px-5 py-3 rounded-2xl font-black text-sm hover:bg-orange-700 transition-all flex items-center gap-2 shadow-lg shadow-orange-600/20">
            <i class="fa-solid fa-plus"></i> TAMBAH PRODUK
        </a>
    </div>

    
    <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100">
        <form action="<?php echo e(route('admin.products.index')); ?>" method="GET" class="flex flex-col lg:flex-row gap-4">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama produk..." 
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white transition-all outline-none">
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="bg-gray-900 text-white px-8 py-3 rounded-2xl font-black text-sm hover:bg-black transition-all">
                    FILTER
                </button>
                <?php if(request('search')): ?>
                    <a href="<?php echo e(route('admin.products.index')); ?>" class="bg-gray-100 text-gray-600 px-6 py-3 rounded-2xl font-bold text-sm hover:bg-gray-200 transition-all flex items-center justify-center">
                        RESET
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    
    <?php if(session('success')): ?>
    <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl flex items-center gap-3 animate-fadeIn">
        <i class="fa-solid fa-circle-check text-green-500"></i>
        <span class="text-sm font-bold"><?php echo e(session('success')); ?></span>
    </div>
    <?php endif; ?>

    
    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-400 text-[10px] uppercase tracking-[0.2em] border-b border-gray-100">
                        <th class="px-6 py-5 font-black">Produk</th>
                        <th class="px-6 py-5 font-black text-center">Harga & Stok</th>
                        <th class="px-6 py-5 font-black text-center">Kriteria AI (SPK)</th>
                        <th class="px-6 py-5 font-black text-center">Status</th>
                        <th class="px-6 py-5 font-black text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50/50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-gray-100 border border-gray-100 overflow-hidden shrink-0 shadow-sm">
                                    <?php if($product->image): ?>
                                        <img src="<?php echo e(Storage::url($product->image)); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center text-gray-300">
                                            <i class="fa-solid fa-image text-xl"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-black text-gray-900 group-hover:text-orange-600 transition-colors truncate"><?php echo e($product->name); ?></h4>
                                    <span class="text-[10px] font-bold text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full border border-orange-100 mt-1 inline-block">
                                        <?php echo e($product->category->name ?? 'Uncategorized'); ?>

                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col items-center">
                                <span class="font-black text-gray-900">Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                                <?php if($product->stock > 10): ?>
                                    <span class="text-[10px] font-bold text-green-600 mt-1"><?php echo e($product->stock); ?> Tersedia</span>
                                <?php else: ?>
                                    <span class="text-[10px] font-bold text-red-500 mt-1 animate-pulse"><i class="fa-solid fa-triangle-exclamation mr-1"></i>Stok Kritis: <?php echo e($product->stock); ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap justify-center gap-1.5 max-w-[150px] mx-auto">
                                <span class="text-[9px] font-black bg-blue-50 text-blue-600 px-2 py-0.5 rounded border border-blue-100 uppercase" title="Taste Level">Taste Lvl <?php echo e($product->taste_level ?? '-'); ?></span>
                                <span class="text-[9px] font-black bg-purple-50 text-purple-600 px-2 py-0.5 rounded border border-purple-100 uppercase" title="Taste Profile"><?php echo e($product->taste_profile); ?></span>
                                <span class="text-[9px] font-black bg-green-50 text-green-600 px-2 py-0.5 rounded border border-green-100 uppercase" title="Difficulty"><?php echo e($product->production_difficulty); ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <?php if($product->is_active): ?>
                                <span class="px-2.5 py-1 bg-green-100 text-green-700 text-[10px] font-black rounded-full border border-green-200 uppercase tracking-tighter">AKTIF</span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 bg-gray-100 text-gray-500 text-[10px] font-black rounded-full border border-gray-200 uppercase tracking-tighter">OFF</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="<?php echo e(route('admin.products.edit', $product->id)); ?>" 
                                   class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-2xl transition-all border border-transparent hover:border-blue-100">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="<?php echo e(route('admin.products.destroy', $product->id)); ?>" method="POST" onsubmit="return confirm('Hapus produk ini secara permanen?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-2xl transition-all border border-transparent hover:border-red-100">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-24 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center text-gray-200">
                                    <i class="fa-solid fa-box-open text-4xl"></i>
                                </div>
                                <p class="text-sm text-gray-400 font-bold uppercase tracking-widest">Belum ada produk ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        
        <?php if($products->hasPages()): ?>
        <div class="px-6 py-6 bg-gray-50/50 border-t border-gray-100">
            <?php echo e($products->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fadeIn { animation: fadeIn 0.4s ease-out forwards; }
    /* Override tailwind pagination dots if needed */
    .pagination svg { display: inline; }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/admin/products/index.blade.php ENDPATH**/ ?>