<?php $__env->startSection('title', 'Tambah Produk Baru'); ?>
<?php $__env->startSection('header', 'Tambah Produk Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">

    <?php if($errors->any()): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
        <p class="font-bold text-sm mb-2"><i class="fa-solid fa-circle-exclamation mr-1"></i> Mohon perbaiki kesalahan berikut:</p>
        <ul class="list-disc pl-5 text-sm space-y-1">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($error); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.products.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
        <?php echo csrf_field(); ?>

        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fa-solid fa-box text-orange-500"></i> Informasi Dasar Produk
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="<?php echo e(old('name')); ?>" required maxlength="200"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gray-50 focus:bg-white"
                        placeholder="Contoh: Bandeng Asap Premium Sidoarjo">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gray-50">
                        <option value="" disabled selected>Pilih kategori...</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(old('category_id') == $cat->id ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="<?php echo e(old('price')); ?>" required min="0" step="500"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white"
                        placeholder="35000">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stok (pcs) <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="<?php echo e(old('stock', 0)); ?>" required min="0"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Berat (gram) <span class="text-red-500">*</span></label>
                    <input type="number" name="weight_gram" value="<?php echo e(old('weight_gram')); ?>" required min="1"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white"
                        placeholder="250">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi Produk <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="4" required maxlength="3000"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white resize-none"
                        placeholder="Deskripsikan produk secara detail..."><?php echo e(old('description')); ?></textarea>
                </div>

                
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Gambar Produk
                        <span class="text-xs font-normal text-gray-400 ml-1">(JPG/PNG/WEBP, maks. 2MB)</span>
                    </label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 border border-gray-200 rounded-xl p-2 bg-gray-50">
                    <p class="text-xs text-gray-400 mt-1"><i class="fa-solid fa-shield-halved text-green-500 mr-1"></i> Server akan memverifikasi tipe file secara nyata (anti shell upload).</p>
                </div>

                
                <div class="flex items-center gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" <?php echo e(old('is_active', '1') ? 'checked' : ''); ?> class="w-4 h-4 text-orange-600 rounded focus:ring-orange-500">
                        <span class="text-sm font-semibold text-gray-700">Produk Aktif</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_best_seller" value="1" <?php echo e(old('is_best_seller') ? 'checked' : ''); ?> class="w-4 h-4 text-orange-600 rounded focus:ring-orange-500">
                        <span class="text-sm font-semibold text-gray-700">Best Seller</span>
                    </label>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fa-solid fa-brain text-blue-500"></i> Atribut SPK Pembeli (SAW)
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Profil Rasa <span class="text-red-500">*</span></label>
                    <select name="taste_profile" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50">
                        <?php $__currentLoopData = ['gurih','manis','pedas','campuran']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($tp); ?>" <?php echo e(old('taste_profile') == $tp ? 'selected' : ''); ?>><?php echo e(ucfirst($tp)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Porsi (orang) <span class="text-red-500">*</span></label>
                    <input type="number" name="serving_size" value="<?php echo e(old('serving_size', 2)); ?>" required min="1" max="100"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Level Gula <span class="text-red-500">*</span></label>
                    <select name="sugar_level" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50">
                        <?php $__currentLoopData = ['rendah','sedang','tinggi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($sl); ?>" <?php echo e(old('sugar_level') == $sl ? 'selected' : ''); ?>><?php echo e(ucfirst($sl)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Level Garam <span class="text-red-500">*</span></label>
                    <select name="salt_level" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50">
                        <?php $__currentLoopData = ['rendah','sedang','tinggi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($sl); ?>" <?php echo e(old('salt_level') == $sl ? 'selected' : ''); ?>><?php echo e(ucfirst($sl)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ketahanan Simpan (hari) <span class="text-red-500">*</span></label>
                    <input type="number" name="shelf_life_days" value="<?php echo e(old('shelf_life_days', 7)); ?>" required min="1"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tingkat Rasa (1–5)</label>
                    <input type="number" name="taste_level" value="<?php echo e(old('taste_level', 3)); ?>" min="1" max="5"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white">
                </div>
                <div class="sm:col-span-2 flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="contains_seafood" value="1" <?php echo e(old('contains_seafood') ? 'checked' : ''); ?> class="w-4 h-4 text-orange-600 rounded">
                        <span class="text-sm text-gray-700">Mengandung Seafood</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="contains_fish" value="1" <?php echo e(old('contains_fish') ? 'checked' : ''); ?> class="w-4 h-4 text-orange-600 rounded">
                        <span class="text-sm text-gray-700">Mengandung Ikan</span>
                    </label>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fa-solid fa-chart-line text-green-500"></i> Atribut SPK Penjual (AHP)
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Margin Keuntungan (%) <span class="text-red-500">*</span></label>
                    <input type="number" name="profit_margin" value="<?php echo e(old('profit_margin')); ?>" required min="0" max="100" step="0.01"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white"
                        placeholder="Contoh: 30">
                    <p class="text-[10px] text-gray-400 mt-1.5 leading-relaxed">
                        <i class="fa-solid fa-circle-info text-blue-500 mr-1"></i> 
                        Rumus: ((Harga Jual - Modal) / Harga Jual) x 100. <br>
                        Nilai ini digunakan AI untuk menentukan prioritas produksi.
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tingkat Kesulitan Produksi <span class="text-red-500">*</span></label>
                    <select name="production_difficulty" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50">
                        <?php $__currentLoopData = ['mudah','sedang','sulit']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($pd); ?>" <?php echo e(old('production_difficulty') == $pd ? 'selected' : ''); ?>><?php echo e(ucfirst($pd)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="sm:col-span-2 flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_stock_surplus" value="1" <?php echo e(old('is_stock_surplus') ? 'checked' : ''); ?> class="w-4 h-4 text-orange-600 rounded">
                        <span class="text-sm text-gray-700">Stok Berlebih</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_material_expensive" value="1" <?php echo e(old('is_material_expensive') ? 'checked' : ''); ?> class="w-4 h-4 text-orange-600 rounded">
                        <span class="text-sm text-gray-700">Bahan Baku Mahal</span>
                    </label>
                </div>
            </div>
        </div>

        
        <div class="flex items-center gap-4">
            <button type="submit" class="bg-orange-600 text-white font-bold px-8 py-3 rounded-xl hover:bg-orange-700 transition-colors shadow-md shadow-orange-600/20">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Produk
            </button>
            <a href="<?php echo e(route('admin.products.index')); ?>" class="text-gray-500 hover:text-gray-700 font-medium text-sm transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/admin/products/create.blade.php ENDPATH**/ ?>