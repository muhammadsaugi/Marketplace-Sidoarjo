<?php $__env->startSection('title', 'Checkout — Sidoarjo Heritage'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50 py-8 min-h-[calc(100vh-80px)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Checkout</h1>
            <p class="text-gray-500">Selesaikan pesanan Anda dengan mengisi detail pengiriman di bawah ini.</p>
        </div>

        
        <?php if($errors->any()): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
            <ul class="list-disc pl-5 space-y-1 text-sm">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

        
        <form action="<?php echo e(route('checkout.process')); ?>" method="POST" id="checkoutForm" class="flex flex-col lg:flex-row gap-8">
            <?php echo csrf_field(); ?>

            
            <div class="w-full lg:w-2/3 space-y-6">

                
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-map-location-dot text-orange-500"></i> Info Penerima & Pengiriman
                    </h2>

                    
                    <div class="flex gap-4 mb-6">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="delivery_method" value="delivery" class="peer sr-only" checked>
                            <div class="p-4 border-2 border-gray-200 rounded-xl text-center peer-checked:border-orange-500 peer-checked:bg-orange-50 transition-all">
                                <i class="fa-solid fa-truck-fast text-orange-500 mb-1 block text-xl"></i>
                                <span class="text-sm font-bold text-gray-900">Kirim ke Alamat</span>
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="delivery_method" value="pickup" class="peer sr-only">
                            <div class="p-4 border-2 border-gray-200 rounded-xl text-center peer-checked:border-orange-500 peer-checked:bg-orange-50 transition-all">
                                <i class="fa-solid fa-store text-orange-500 mb-1 block text-xl"></i>
                                <span class="text-sm font-bold text-gray-900">Ambil di Toko</span>
                            </div>
                        </label>
                    </div>

                    <?php
                        $user = auth()->user();
                        $kecamatanSidoarjo = [
                            'Sidoarjo','Buduran','Candi','Porong','Krembung',
                            'Tulangan','Tanggulangin','Jabon','Krian','Balong Bendo',
                            'Wonoayu','Tarik','Prambon','Taman','Waru',
                            'Gedangan','Sedati','Sukodono',
                        ];
                        // Auto-fill dari profil jika belum ada old input
                        $fillAddress  = old('delivery_address',  $user->address_street   ?? '');
                        $fillDistrict = old('delivery_district',  $user->address_district ?? '');
                        $fillPostal   = old('delivery_postal_code', $user->address_postal_code ?? '');
                    ?>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Penerima</label>
                            <input type="text" name="customer_name" required
                                value="<?php echo e(old('customer_name', $user->name)); ?>"
                                class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                                placeholder="Nama lengkap penerima">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor Handphone</label>
                            <input type="tel" name="customer_phone" required
                                value="<?php echo e(old('customer_phone', $user->phone ?? '')); ?>"
                                class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                                placeholder="08123456789">
                        </div>

                        
                        <div class="col-span-2" id="addressFields">
                            <div class="bg-blue-50 border border-blue-100 rounded-xl px-4 py-2.5 mb-4 flex items-center gap-2 text-xs text-blue-700">
                                <i class="fa-solid fa-circle-info"></i>
                                Pengiriman hanya melayani wilayah <strong class="ml-1">Kabupaten Sidoarjo</strong>.
                                <?php if($user->address_street): ?>
                                    <span class="ml-auto text-blue-500 font-semibold">Alamat diisi dari profil Anda.</span>
                                <?php endif; ?>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div class="col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Lengkap</label>
                                    <textarea name="delivery_address" rows="3"
                                        class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white resize-none"
                                        placeholder="Jl. Diponegoro No. 12, RT 01/RW 02..."><?php echo e($fillAddress); ?></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                        Kecamatan <span class="text-red-500">*</span>
                                    </label>
                                    <select name="delivery_district"
                                        class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white appearance-none">
                                        <option value="">-- Pilih Kecamatan --</option>
                                        <?php $__currentLoopData = $kecamatanSidoarjo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($kec); ?>" <?php echo e($fillDistrict === $kec ? 'selected' : ''); ?>>
                                                Kec. <?php echo e($kec); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kota / Kabupaten</label>
                                    <input type="text" value="Kabupaten Sidoarjo" disabled
                                        class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-100 text-gray-500 cursor-not-allowed">
                                    <input type="hidden" name="delivery_city" value="Kabupaten Sidoarjo">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kode Pos</label>
                                    <input type="text" name="delivery_postal_code" maxlength="6"
                                        value="<?php echo e($fillPostal); ?>"
                                        class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                                        placeholder="61201">
                                </div>
                            </div>
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Catatan (Opsional)</label>
                            <input type="text" name="notes"
                                value="<?php echo e(old('notes')); ?>"
                                class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all bg-gray-50 focus:bg-white"
                                placeholder="Titip di pos satpam, hubungi dulu sebelum kirim, dll.">
                        </div>
                    </div>
                </div>

            </div>

            
            <div class="w-full lg:w-1/3">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-8 sticky top-28">
                    <h2 class="text-lg font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Pesanan Anda</h2>

                    
                    <div class="space-y-4 mb-6 max-h-48 overflow-y-auto pr-1">
                        <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-3">
                            <?php
                                $imageUrl = $item['product']->image;
                                if ($imageUrl && !Str::startsWith($imageUrl, ['http://', 'https://'])) {
                                    $imageUrl = Storage::url($imageUrl);
                                }
                            ?>
                            <img src="<?php echo e($imageUrl ?? 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1'); ?>"
                                class="w-12 h-12 rounded-lg object-cover border border-gray-200 shrink-0"
                                alt="<?php echo e(e($item['product']->name)); ?>">
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-bold text-gray-900 truncate"><?php echo e($item['product']->name); ?></h4>
                                <span class="text-xs text-gray-500"><?php echo e($item['qty']); ?> x Rp<?php echo e(number_format($item['product']->price, 0, ',', '.')); ?></span>
                            </div>
                            <span class="text-sm font-bold text-gray-900 shrink-0">Rp<?php echo e(number_format($item['line_total'], 0, ',', '.')); ?></span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <hr class="border-dashed border-gray-200 mb-5">

                    
                    <div class="space-y-3 text-sm text-gray-600 mb-5">
                        <div class="flex justify-between">
                            <span>Subtotal Produk</span>
                            <span class="font-bold text-gray-900">Rp<?php echo e(number_format($subtotal, 0, ',', '.')); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Biaya Pengiriman</span>
                            <span class="font-bold text-gray-900" id="shippingLabel">Rp3.000</span>
                        </div>
                    </div>

                    <hr class="border-gray-100 mb-5">

                    <div class="flex justify-between items-center mb-6 bg-orange-50 p-4 rounded-xl border border-orange-100">
                        <span class="font-bold text-orange-900">Total Pembayaran</span>
                        <span class="text-xl font-black text-orange-600 tracking-tight" id="totalLabel">
                            Rp<?php echo e(number_format($subtotal + 3000, 0, ',', '.')); ?>

                        </span>
                    </div>

                    
                    <button type="submit" id="submitBtn"
                        class="w-full bg-gray-900 text-white font-bold text-lg py-4 rounded-xl hover:bg-black focus:ring-4 focus:ring-gray-300 transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-shield-check text-green-400"></i> Buat Pesanan
                    </button>

                    <p class="text-center text-xs text-gray-400 mt-4 flex items-center justify-center gap-1">
                        <i class="fa-solid fa-lock"></i> Transaksi aman & terenkripsi
                    </p>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    // Toggle tampilan field alamat berdasarkan metode pengiriman
    const deliveryRadios = document.querySelectorAll('input[name="delivery_method"]');
    const addressFields  = document.getElementById('addressFields');
    const shippingLabel  = document.getElementById('shippingLabel');
    const totalLabel     = document.getElementById('totalLabel');
    const subtotal       = <?php echo e($subtotal); ?>;

    function updateView() {
        const method = document.querySelector('input[name="delivery_method"]:checked').value;
        if (method === 'delivery') {
            addressFields.classList.remove('hidden');
            shippingLabel.textContent = 'Rp3.000';
            totalLabel.textContent    = 'Rp' + (subtotal + 3000).toLocaleString('id-ID');
        } else {
            addressFields.classList.add('hidden');
            shippingLabel.textContent = 'Gratis (Ambil di Toko)';
            totalLabel.textContent    = 'Rp' + subtotal.toLocaleString('id-ID');
        }
    }

    deliveryRadios.forEach(r => r.addEventListener('change', updateView));
    updateView();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/checkout/index.blade.php ENDPATH**/ ?>