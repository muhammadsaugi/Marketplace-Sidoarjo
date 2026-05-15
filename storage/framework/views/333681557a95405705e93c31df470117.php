<?php $__env->startSection('title', 'Pembayaran Berhasil'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-[calc(100vh-80px)] bg-gray-50 flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-[2.5rem] shadow-2xl p-8 md:p-10 text-center border border-gray-100 relative overflow-hidden">
        
        
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-green-500/5 rounded-full blur-2xl"></div>
        
        <div class="relative">
            <div class="w-24 h-24 bg-green-50 text-green-600 rounded-full flex items-center justify-center mx-auto mb-8 shadow-inner">
                <i class="fa-solid fa-check text-4xl animate-bounce"></i>
            </div>
            
            <h2 class="text-3xl font-black text-gray-900 mb-3 tracking-tight">Pembayaran Sukses!</h2>
            <p class="text-gray-500 text-sm leading-relaxed mb-8">Terima kasih atas pesanan Anda. Kami telah menerima pembayaran untuk pesanan <strong>#<?php echo e($order->order_code); ?></strong> dan akan segera memprosesnya.</p>
            
            <div class="bg-gray-50 rounded-3xl p-6 mb-8 border border-gray-100 text-left">
                <div class="flex justify-between text-xs font-black text-gray-400 uppercase tracking-widest mb-3">
                    <span>Detail Pesanan</span>
                </div>
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Total Dibayar</span>
                        <span class="font-bold text-gray-900">Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Status</span>
                        <span class="text-green-600 font-bold">LUNAS</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3">
                <a href="<?php echo e(route('orders.detail', $order->id)); ?>" class="w-full bg-gray-900 text-white font-black py-4 rounded-2xl hover:bg-black transition-all shadow-xl shadow-gray-900/20 active:scale-[0.98]">
                    LIHAT DETAIL PESANAN
                </a>
                <a href="<?php echo e(route('products.index')); ?>" class="w-full bg-white text-gray-600 font-bold py-4 rounded-2xl hover:bg-gray-50 transition-all border border-gray-100">
                    LANJUT BELANJA
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/orders/success.blade.php ENDPATH**/ ?>