<?php $__env->startSection('title', 'Manajemen Pesanan'); ?>
<?php $__env->startSection('header', 'Daftar Pesanan Masuk'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-4">

    
    <?php if(session('success')): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-circle-check text-green-500"></i> <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-circle-exclamation text-red-500"></i> <?php echo e(session('error')); ?>

    </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        
        <form action="<?php echo e(route('admin.orders.index')); ?>" method="GET"
              class="p-5 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gray-50/50">

            <div class="flex items-center gap-3 flex-wrap">
                
                <select name="status" onchange="this.form.submit()"
                    class="bg-white border border-gray-200 rounded-lg text-sm py-2 px-3 text-gray-600 focus:ring-orange-500 shadow-sm">
                    <option value="">Semua Status</option>
                    <?php $__currentLoopData = ['pending'=>'Baru','paid'=>'Dibayar','processing'=>'Diproses','shipped'=>'Dikirim','completed'=>'Selesai','cancelled'=>'Dibatalkan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($val); ?>" <?php echo e(request('status') === $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <?php if(request()->anyFilled(['status', 'search'])): ?>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="text-xs text-red-500 hover:text-red-600 font-medium flex items-center gap-1">
                    <i class="fa-solid fa-xmark"></i> Reset
                </a>
                <?php endif; ?>
            </div>

            
            <div class="relative">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                    placeholder="Cari No. Invoice / Nama..."
                    class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 w-full md:w-64 bg-white shadow-sm">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>
        </form>

        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white text-gray-400 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-bold">Detail Pesanan</th>
                        <th class="px-6 py-4 font-bold">Tanggal</th>
                        <th class="px-6 py-4 font-bold text-right">Total</th>
                        <th class="px-6 py-4 font-bold text-center">Status</th>
                        <th class="px-6 py-4 font-bold text-center">Ubah Status & Resi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-50">

                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">

                        
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center font-bold text-sm shrink-0">
                                    <?php echo e(strtoupper(substr($order->user->name ?? 'U', 0, 2))); ?>

                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-sm"><?php echo e($order->order_code); ?></h4>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        <i class="fa-regular fa-user mr-1"></i><?php echo e($order->customer_name); ?>

                                        <?php if($order->delivery_method === 'delivery'): ?>
                                        <span class="ml-2 text-blue-500"><i class="fa-solid fa-truck-fast"></i> Kirim</span>
                                        <?php else: ?>
                                        <span class="ml-2 text-green-500"><i class="fa-solid fa-store"></i> Ambil</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </td>

                        
                        <td class="px-6 py-4 text-gray-500 text-xs whitespace-nowrap">
                            <?php echo e($order->created_at->format('d M Y')); ?><br>
                            <span class="text-gray-400"><?php echo e($order->created_at->format('H:i')); ?></span>
                        </td>

                        
                        <td class="px-6 py-4 font-bold text-gray-900 text-right whitespace-nowrap">
                            Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?>

                        </td>

                        
                        <td class="px-6 py-4 text-center">
                            <?php
                                $badgeMap = [
                                    'pending'    => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                    'paid'       => 'bg-green-100 text-green-700 border-green-200',
                                    'processing' => 'bg-blue-100 text-blue-700 border-blue-200',
                                    'shipped'    => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                    'completed'  => 'bg-gray-100 text-gray-700 border-gray-200',
                                    'cancelled'  => 'bg-red-100 text-red-600 border-red-200',
                                ];
                                $labelMap = [
                                    'pending'    => 'Pending',
                                    'paid'       => 'Dibayar',
                                    'processing' => 'Diproses',
                                    'shipped'    => 'Dikirim',
                                    'completed'  => 'Selesai',
                                    'cancelled'  => 'Dibatalkan',
                                ];
                                $badge = $badgeMap[$order->status] ?? 'bg-gray-100 text-gray-600 border-gray-200';
                                $label = $labelMap[$order->status] ?? $order->status;
                            ?>
                            <span class="text-xs font-bold px-3 py-1 rounded border <?php echo e($badge); ?>"><?php echo e($label); ?></span>

                            
                            <?php if($order->tracking_number): ?>
                            <p class="text-[10px] text-indigo-600 font-mono mt-1">
                                <i class="fa-solid fa-barcode"></i> <?php echo e($order->tracking_number); ?>

                            </p>
                            <?php endif; ?>
                        </td>

                        
                        <td class="px-6 py-4">
                            <?php
                                // Tampilkan form hanya jika masih bisa diubah
                                $validTransitions = [
                                    'pending'    => ['processing', 'cancelled'],
                                    'processing' => ['shipped', 'cancelled'],
                                    'shipped'    => ['completed'],
                                    'paid'       => ['processing', 'cancelled'],
                                    'completed'  => [],
                                    'cancelled'  => [],
                                ];
                                $options = $validTransitions[$order->status] ?? [];
                            ?>

                            <?php if(!empty($options)): ?>
                            <form action="<?php echo e(route('admin.orders.update', $order->id)); ?>" method="POST" class="flex flex-col gap-2">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>

                                <div class="flex items-center gap-2">
                                    <select name="status"
                                        class="text-xs border-gray-200 rounded-lg py-1.5 pl-2 pr-6 focus:ring-orange-500 text-gray-700 bg-white flex-1">
                                        <option value="<?php echo e($order->status); ?>" disabled selected><?php echo e($label); ?></option>
                                        <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($opt); ?>">
                                            <?php echo e($labelMap[$opt] ?? $opt); ?>

                                        </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <button type="submit"
                                        class="bg-gray-900 text-white w-7 h-7 rounded-lg hover:bg-black flex items-center justify-center transition-colors shrink-0"
                                        title="Simpan">
                                        <i class="fa-solid fa-check text-xs"></i>
                                    </button>
                                </div>

                                
                                <?php if(in_array('shipped', $options) || $order->status === 'shipped'): ?>
                                <input type="text" name="tracking_number"
                                    value="<?php echo e($order->tracking_number); ?>"
                                    placeholder="No. Resi Kurir (Opsional)"
                                    maxlength="100"
                                    class="text-xs w-full border-gray-200 rounded-lg py-1.5 px-3 mb-2 focus:ring-orange-500 focus:border-orange-500 placeholder-gray-300 bg-orange-50/50">
                                
                                <?php if($order->delivery_method === 'delivery'): ?>
                                <select name="driver_id" class="text-xs w-full border-gray-200 rounded-lg py-1.5 px-3 focus:ring-orange-500 bg-orange-50/50">
                                    <option value="">Pilih Driver (Wajib)</option>
                                    <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($driver->id); ?>" <?php echo e($order->driver_id == $driver->id ? 'selected' : ''); ?>><?php echo e($driver->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php endif; ?>
                                <?php endif; ?>
                            </form>
                            <?php else: ?>
                            <span class="text-xs text-gray-400 italic">Tidak dapat diubah</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-gray-400">
                            <i class="fa-solid fa-inbox text-4xl mb-3 block"></i>
                            <p class="font-medium">Belum ada pesanan masuk</p>
                        </td>
                    </tr>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>

        
        <?php if($orders->hasPages()): ?>
        <div class="px-6 py-4 border-t border-gray-100">
            <?php echo e($orders->links()); ?>

        </div>
        <?php endif; ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>