<?php $__env->startSection('title', 'Riwayat Pesanan Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50 py-8 min-h-[calc(100vh-80px)]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-1">Riwayat Pesanan</h1>
            <p class="text-gray-500">Lacak status pesanan dan lihat detail invoice Anda.</p>
        </div>

        
        <div class="space-y-5">
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $statusConfig = [
                    'pending'    => ['icon'=>'fa-clock',          'color'=>'text-yellow-500', 'badge'=>'bg-yellow-100 text-yellow-700 border-yellow-200', 'label'=>'Menunggu Pembayaran'],
                    'paid'       => ['icon'=>'fa-circle-check',   'color'=>'text-green-500',  'badge'=>'bg-green-100 text-green-700 border-green-200',   'label'=>'Pembayaran Diterima'],
                    'processing' => ['icon'=>'fa-gears',          'color'=>'text-blue-500',   'badge'=>'bg-blue-100 text-blue-700 border-blue-200',       'label'=>'Sedang Diproses'],
                    'shipped'    => ['icon'=>'fa-truck-fast',     'color'=>'text-indigo-500', 'badge'=>'bg-indigo-100 text-indigo-700 border-indigo-200', 'label'=>'Sedang Dikirim'],
                    'completed'  => ['icon'=>'fa-box-open',       'color'=>'text-green-600',  'badge'=>'bg-green-100 text-green-700 border-green-200',    'label'=>'Selesai'],
                    'cancelled'  => ['icon'=>'fa-circle-xmark',   'color'=>'text-red-500',    'badge'=>'bg-red-100 text-red-600 border-red-200',          'label'=>'Dibatalkan'],
                ];
                $cfg = $statusConfig[$order->status] ?? $statusConfig['pending'];

                // Ambil item pertama untuk preview
                $firstItem  = $order->items->first();
                $totalItems = $order->items->count();
            ?>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">

                
                <div class="p-4 sm:p-5 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid <?php echo e($cfg['icon']); ?> text-xl <?php echo e($cfg['color']); ?>"></i>
                        <div>
                            <span class="text-[11px] text-gray-400 uppercase tracking-wider">No. Invoice</span>
                            <h3 class="font-black text-gray-900 text-sm tracking-wide"><?php echo e($order->order_code); ?></h3>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold px-3 py-1.5 rounded-full border <?php echo e($cfg['badge']); ?>">
                            <?php echo e($cfg['label']); ?>

                        </span>
                        <span class="text-xs text-gray-400 hidden sm:inline">
                            <?php echo e($order->created_at->format('d M Y')); ?>

                        </span>
                    </div>
                </div>

                
                <div class="p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center gap-5">

                    
                    <div class="flex items-center gap-4 flex-1 min-w-0">
                        <?php if($firstItem): ?>
                        <div class="w-16 h-16 shrink-0 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 relative">
                            <?php if($firstItem->product && $firstItem->product->image): ?>
                                <img src="<?php echo e(Storage::url($firstItem->product->image)); ?>"
                                     alt="<?php echo e(e($firstItem->product_name)); ?>"
                                     class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <i class="fa-solid fa-image text-2xl"></i>
                                </div>
                            <?php endif; ?>
                            
                            <?php if($totalItems > 1): ?>
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center text-white font-bold text-xs">
                                +<?php echo e($totalItems - 1); ?> Item
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-bold text-gray-900 text-sm truncate">
                                <?php echo e($firstItem->product_name); ?>

                                <?php if($totalItems > 1): ?>
                                    <span class="text-gray-400 font-normal">& <?php echo e($totalItems - 1); ?> produk lainnya</span>
                                <?php endif; ?>
                            </h4>
                            <p class="text-sm text-gray-500 mt-0.5">
                                Total: <span class="font-black text-orange-600">Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></span>
                            </p>
                            
                            <?php if($order->tracking_number): ?>
                            <p class="text-xs text-indigo-600 mt-1 font-mono">
                                <i class="fa-solid fa-barcode mr-1"></i> <?php echo e($order->tracking_number); ?>

                            </p>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <p class="text-sm text-gray-400 italic">Tidak ada item</p>
                        <?php endif; ?>
                    </div>

                    
                    <div class="flex gap-2 w-full sm:w-auto shrink-0">
                        <a href="<?php echo e(route('orders.detail', $order->id)); ?>"
                            class="flex-1 sm:flex-none text-center bg-white border border-gray-200 text-gray-700 hover:border-orange-500 hover:text-orange-600 font-bold px-5 py-2.5 rounded-xl transition-colors text-sm">
                            Lihat Detail
                        </a>

                        <?php if($order->status === 'pending'): ?>
                        <a href="<?php echo e(route('payment.show', $order->id)); ?>"
                            class="flex-1 sm:flex-none text-center bg-orange-600 text-white font-bold px-5 py-2.5 rounded-xl hover:bg-orange-700 transition-colors text-sm shadow-md shadow-orange-600/20">
                            Bayar Sekarang
                        </a>
                        <?php elseif($order->status === 'shipped' && $order->tracking_number): ?>
                        <a href="https://cekresi.com/?noresi=<?php echo e($order->tracking_number); ?>" target="_blank" rel="noopener"
                            class="flex-1 sm:flex-none text-center bg-indigo-600 text-white font-bold px-5 py-2.5 rounded-xl hover:bg-indigo-700 transition-colors text-sm">
                            Lacak Paket
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            
            <div class="text-center py-20 bg-white rounded-2xl border border-gray-100 shadow-sm">
                <div class="w-20 h-20 bg-orange-50 rounded-full flex items-center justify-center mx-auto mb-5">
                    <i class="fa-solid fa-box-open text-3xl text-orange-300"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Pesanan</h2>
                <p class="text-gray-400 mb-6 max-w-sm mx-auto text-sm">
                    Kamu belum pernah memesan di sini. Yuk mulai belanja oleh-oleh khas Sidoarjo!
                </p>
                <a href="<?php echo e(route('products.index')); ?>"
                    class="bg-orange-600 text-white font-bold px-8 py-3 rounded-xl hover:bg-orange-700 transition-colors shadow-md shadow-orange-600/20 inline-block">
                    <i class="fa-solid fa-store mr-2"></i> Mulai Belanja
                </a>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php use Illuminate\Support\Facades\Storage; ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/orders/index.blade.php ENDPATH**/ ?>