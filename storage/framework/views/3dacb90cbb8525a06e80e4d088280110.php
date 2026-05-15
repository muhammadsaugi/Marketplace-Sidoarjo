<?php $__env->startSection('title', 'Kelola Kategori Produk'); ?>
<?php $__env->startSection('header', 'Kelola Kategori'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Daftar Kategori</h2>
            <p class="text-sm text-gray-500">Total <?php echo e($categories->total()); ?> kategori tersedia</p>
        </div>
        <a href="<?php echo e(route('admin.categories.create')); ?>" class="bg-orange-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-orange-700 transition-all flex items-center gap-2 shadow-md shadow-orange-600/20">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Kategori Baru
        </a>
    </div>

    
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
        <form action="<?php echo e(route('admin.categories.index')); ?>" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama kategori..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all">
            </div>
            <button type="submit" class="bg-gray-900 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-black transition-all">
                Filter
            </button>
            <?php if(request('search')): ?>
                <a href="<?php echo e(route('admin.categories.index')); ?>" class="bg-gray-100 text-gray-600 px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-gray-200 transition-all text-center">
                    Reset
                </a>
            <?php endif; ?>
        </form>
    </div>

    
    <?php if(session('success')): ?>
    <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3 animate-fadeIn">
        <i class="fa-solid fa-circle-check text-green-500"></i>
        <span class="text-sm font-medium"><?php echo e(session('success')); ?></span>
    </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-3 animate-fadeIn">
        <i class="fa-solid fa-circle-xmark text-red-500"></i>
        <span class="text-sm font-medium"><?php echo e(session('error')); ?></span>
    </div>
    <?php endif; ?>

    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-400 text-[10px] uppercase tracking-widest border-b border-gray-100">
                        <th class="px-6 py-4 font-black">ID</th>
                        <th class="px-6 py-4 font-black">Kategori</th>
                        <th class="px-6 py-4 font-black">Deskripsi</th>
                        <th class="px-6 py-4 font-black text-center">Produk</th>
                        <th class="px-6 py-4 font-black text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50/50 transition-colors group">
                        <td class="px-6 py-4 text-xs font-bold text-gray-400">#<?php echo e($category->id); ?></td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-bold text-gray-900 group-hover:text-orange-600 transition-colors"><?php echo e($category->name); ?></span>
                                <span class="text-[10px] text-gray-400 font-mono"><?php echo e($category->slug); ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-xs text-gray-500 max-w-xs truncate"><?php echo e($category->description ?? '-'); ?></p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center justify-center bg-orange-50 text-orange-700 text-[10px] font-black px-2.5 py-1 rounded-full border border-orange-100">
                                <?php echo e($category->products_count); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="<?php echo e(route('admin.categories.edit', $category->id)); ?>" 
                                   class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="<?php echo e(route('admin.categories.destroy', $category->id)); ?>" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <i class="fa-solid fa-folder-open text-4xl text-gray-100"></i>
                                <p class="text-sm text-gray-400 font-medium">Data kategori tidak ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        
        <?php if($categories->hasPages()): ?>
        <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100">
            <?php echo e($categories->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fadeIn { animation: fadeIn 0.4s ease-out forwards; }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>