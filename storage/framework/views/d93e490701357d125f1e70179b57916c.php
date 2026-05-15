<?php $__env->startSection('title', 'Moderasi Ulasan Pelanggan'); ?>
<?php $__env->startSection('header', 'Moderasi Ulasan'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h3 class="text-lg font-bold text-gray-900">Daftar Testimoni</h3>
            <p class="text-sm text-gray-500">Kelola ulasan yang muncul di landing page utama.</p>
        </div>
        <div class="flex gap-2">
            <form action="<?php echo e(route('admin.testimonials.sync')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="px-4 py-1.5 bg-orange-600 text-white text-xs font-black rounded-xl hover:bg-orange-700 transition-all flex items-center gap-2 shadow-lg shadow-orange-600/20">
                    <i class="fa-solid fa-sync-alt"></i>
                    SINKRONKAN RATING
                </button>
            </form>
            <span class="px-4 py-1.5 bg-blue-50 text-blue-600 text-xs font-bold rounded-xl border border-blue-100 flex items-center">
                Total: <?php echo e($testimonials->count()); ?>

            </span>
        </div>
    </div>

    <?php if(session('success')): ?>
    <div class="m-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3 animate-fadeIn">
        <i class="fa-solid fa-circle-check text-green-500"></i>
        <span class="text-sm font-medium"><?php echo e(session('success')); ?></span>
    </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold">Pelanggan & Produk</th>
                    <th class="px-6 py-4 font-bold text-center">Rating</th>
                    <th class="px-6 py-4 font-bold">Ulasan</th>
                    <th class="px-6 py-4 font-bold text-center">Status</th>
                    <th class="px-6 py-4 font-bold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="font-bold text-gray-900"><?php echo e($item->customer_name); ?></span>
                            <span class="text-xs text-gray-400">Order: #<?php echo e($item->order->order_code ?? $item->order_id); ?></span>
                            <span class="text-[11px] text-orange-600 font-medium mt-1">
                                <i class="fa-solid fa-box mr-1"></i> <?php echo e($item->product->name ?? 'Produk Dihapus'); ?>

                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-0.5">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="fa-solid fa-star text-[10px] <?php echo e($i <= $item->rating ? 'text-yellow-400' : 'text-gray-200'); ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm text-gray-600 max-w-xs truncate" title="<?php echo e($item->review); ?>">
                            <?php echo e($item->review); ?>

                        </p>
                        <span class="text-[10px] text-gray-400 block mt-1"><?php echo e($item->created_at->format('d M Y, H:i')); ?></span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <?php if($item->is_approved): ?>
                            <span class="px-2.5 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full border border-green-200">
                                <i class="fa-solid fa-circle-check mr-1"></i> PUBLISH
                            </span>
                        <?php else: ?>
                            <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 text-[10px] font-bold rounded-full border border-yellow-200">
                                <i class="fa-solid fa-clock mr-1"></i> PENDING
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form action="<?php echo e(route('admin.testimonials.toggle', $item->id)); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <button type="submit" 
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all
                                <?php echo e($item->is_approved 
                                    ? 'bg-red-50 text-red-600 hover:bg-red-100' 
                                    : 'bg-green-50 text-green-600 hover:bg-green-100'); ?>">
                                <i class="fa-solid <?php echo e($item->is_approved ? 'fa-eye-slash' : 'fa-eye'); ?>"></i>
                                <?php echo e($item->is_approved ? 'Sembunyikan' : 'Tampilkan'); ?>

                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <i class="fa-solid fa-comment-slash text-4xl text-gray-200 mb-3"></i>
                            <p class="text-gray-400 text-sm font-medium">Belum ada ulasan dari pelanggan.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/admin/testimonials/index.blade.php ENDPATH**/ ?>