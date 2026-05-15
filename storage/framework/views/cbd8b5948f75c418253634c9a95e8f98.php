<?php $__env->startSection('title', 'Driver Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Pesanan Aktif (Driver)</h1>
    </div>

    <?php if(session('success')): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6">
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="font-bold text-lg text-gray-900">#<?php echo e($order->order_code); ?></h3>
                    <p class="text-sm text-gray-500"><?php echo e($order->customer_name); ?></p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo e($order->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-indigo-100 text-indigo-700'); ?>">
                    <?php echo e(ucfirst($order->status)); ?>

                </span>
            </div>
            
            <div class="text-sm text-gray-600 mb-6 flex-1">
                <p class="mb-2"><i class="fa-solid fa-map-location-dot mr-2"></i> <?php echo e($order->delivery_address); ?>, <?php echo e($order->delivery_city); ?></p>
                <p><i class="fa-solid fa-phone mr-2"></i> <?php echo e($order->customer_phone); ?></p>
            </div>

            <a href="<?php echo e(route('driver.show', $order->id)); ?>" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 rounded-xl text-center transition-colors">
                Detail & Proses
            </a>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full py-12 text-center text-gray-500">
            <i class="fa-solid fa-box-open text-4xl mb-4 block"></i>
            <p>Tidak ada pesanan yang ditugaskan kepada Anda saat ini.</p>
        </div>
        <?php endif; ?>
    </div>

    <div class="mt-8">
        <?php echo e($orders->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.driver', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/driver/dashboard.blade.php ENDPATH**/ ?>