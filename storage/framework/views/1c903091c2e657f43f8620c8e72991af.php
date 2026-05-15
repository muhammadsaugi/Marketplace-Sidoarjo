<?php $__env->startSection('title', 'Dashboard Utama'); ?>
<?php $__env->startSection('header', 'Overview Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-orange-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Pendapatan</h3>
                <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-gray-900 mb-1">
                Rp<?php echo e(number_format($totalRevenue, 0, ',', '.')); ?>

            </div>
            <?php if($revenueGrowth >= 0): ?>
                <p class="text-xs text-green-600 font-bold flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up"></i> +<?php echo e($revenueGrowth); ?>% dari bulan lalu
                </p>
            <?php else: ?>
                <p class="text-xs text-red-500 font-bold flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-down"></i> <?php echo e($revenueGrowth); ?>% dari bulan lalu
                </p>
            <?php endif; ?>
        </div>

        
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-blue-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Pesanan Bulan Ini</h3>
                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-gray-900 mb-1"><?php echo e($newOrdersCount); ?></div>
            <p class="text-xs text-blue-600 font-bold flex items-center gap-1">
                <i class="fa-solid fa-clock"></i>
                <?php echo e($pendingOrderCount); ?> Menunggu Diproses
            </p>
        </div>

        
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-purple-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Produk</h3>
                <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center">
                    <i class="fa-solid fa-box-open"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-gray-900 mb-1"><?php echo e($totalProducts); ?></div>
            <?php if($lowStockCount > 0): ?>
                <p class="text-xs text-red-500 font-bold flex items-center gap-1 animate-pulse">
                    <i class="fa-solid fa-triangle-exclamation"></i> <?php echo e($lowStockCount); ?> Stok Menipis!
                </p>
            <?php else: ?>
                <p class="text-xs text-green-600 font-bold flex items-center gap-1">
                    <i class="fa-solid fa-check-circle"></i> Semua Stok Aman
                </p>
            <?php endif; ?>
        </div>

        
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-green-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Pembeli Terdaftar</h3>
                <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-gray-900 mb-1"><?php echo e($totalBuyers); ?></div>
            <p class="text-xs text-green-600 font-bold flex items-center gap-1">
                <i class="fa-solid fa-user-plus"></i> Member Aktif
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Statistik Penjualan</h2>
                    <p class="text-xs text-gray-400 mt-0.5"><?php echo e(now()->translatedFormat('F Y')); ?></p>
                </div>
                <span class="text-sm font-bold text-orange-600 bg-orange-50 px-3 py-1 rounded-full border border-orange-100">
                    Bulan Ini
                </span>
            </div>

            
            <div class="h-52 flex items-end justify-between gap-3 sm:gap-6 pb-2 border-b border-gray-100 px-2 relative">
                
                <div class="absolute w-full border-b border-dashed border-gray-100 bottom-[25%] z-0"></div>
                <div class="absolute w-full border-b border-dashed border-gray-100 bottom-[50%] z-0"></div>
                <div class="absolute w-full border-b border-dashed border-gray-100 bottom-[75%] z-0"></div>

                <?php $__currentLoopData = $chartData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $heightPct = $maxChart > 0 ? round(($value / $maxChart) * 100) : 0;
                    $heightPct = max($heightPct, 3); // Minimal 3% agar bar tetap terlihat
                    $isMax     = $value === max($chartData) && $value > 0;
                ?>
                <div class="w-full flex flex-col items-center gap-2 relative z-10 group cursor-default">
                    
                    <div class="opacity-0 group-hover:opacity-100 absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white text-[10px] font-bold py-1 px-2 rounded whitespace-nowrap transition-opacity z-20">
                        Rp<?php echo e(number_format($value, 0, ',', '.')); ?>

                    </div>
                    
                    <div class="w-full rounded-t-lg transition-all duration-300 <?php echo e($isMax ? 'bg-orange-500 shadow-[0_0_15px_rgba(249,115,22,0.4)]' : 'bg-orange-200 hover:bg-orange-300'); ?>"
                         style="height: <?php echo e($heightPct); ?>%">
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="flex justify-between text-xs text-gray-400 font-bold mt-3 px-2">
                <span>Minggu 1</span>
                <span>Minggu 2</span>
                <span>Minggu 3</span>
                <span>Minggu 4</span>
            </div>

            
            <div class="mt-4 pt-4 border-t border-gray-50 flex items-center justify-between">
                <span class="text-xs text-gray-400">Total bulan ini</span>
                <span class="text-sm font-black text-gray-900">
                    Rp<?php echo e(number_format(array_sum($chartData), 0, ',', '.')); ?>

                </span>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-gray-900">Pesanan Terbaru</h2>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                    Lihat Semua
                </a>
            </div>

            <div class="space-y-3 flex-1">
                <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100">
                    
                    <div class="w-9 h-9 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm shrink-0">
                        <?php echo e(strtoupper(substr($order->user->name ?? 'U', 0, 2))); ?>

                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-bold text-gray-900 truncate"><?php echo e($order->user->name ?? 'Tamu'); ?></h4>
                        <p class="text-xs text-gray-500">Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></p>
                    </div>

                    
                    <?php if($order->status === 'pending'): ?>
                        <span class="bg-yellow-100 text-yellow-700 text-[10px] font-bold px-2 py-1 rounded shrink-0">Baru</span>
                    <?php elseif($order->status === 'paid'): ?>
                        <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-1 rounded shrink-0">Dibayar</span>
                    <?php elseif($order->status === 'processing'): ?>
                        <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-1 rounded shrink-0">Proses</span>
                    <?php elseif($order->status === 'shipped'): ?>
                        <span class="bg-indigo-100 text-indigo-700 text-[10px] font-bold px-2 py-1 rounded shrink-0">Dikirim</span>
                    <?php else: ?>
                        <span class="bg-gray-100 text-gray-600 text-[10px] font-bold px-2 py-1 rounded shrink-0">Selesai</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-8 text-gray-400">
                    <i class="fa-solid fa-inbox text-3xl mb-2 block"></i>
                    <p class="text-sm">Belum ada pesanan masuk</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>