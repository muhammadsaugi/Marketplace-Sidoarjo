<?php $__env->startSection('title', 'Edit Profil Saya'); ?>
<?php $__env->startSection('header', 'Pengaturan Akun'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50 py-8 min-h-[calc(100vh-80px)]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        
        <?php if(auth()->user()->role !== 'owner'): ?>
        <div class="mb-8">
            <h1 class="text-2xl font-extrabold text-gray-900 mb-1">Profil Saya</h1>
            <p class="text-gray-500 text-sm">Kelola informasi pribadi dan alamat pengiriman Anda.</p>
        </div>
        <?php endif; ?>

        
        <?php if(session('success')): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6 flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-green-500"></i>
            <span class="text-sm font-medium"><?php echo e(session('success')); ?></span>
        </div>
        <?php endif; ?>

        
        <?php if($errors->any()): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
            <p class="font-bold text-sm mb-2 flex items-center gap-2"><i class="fa-solid fa-circle-exclamation"></i> Mohon perbaiki kesalahan berikut:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($error); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

        <form action="<?php echo e(route('profile.update')); ?>" method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-sm font-bold text-gray-900 mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-user text-orange-500"></i> Informasi Pribadi
                </h2>

                
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-orange-100 text-orange-700 flex items-center justify-center font-black text-2xl">
                        <?php echo e(strtoupper(substr($user->name, 0, 2))); ?>

                    </div>
                    <div>
                        <p class="font-bold text-gray-900"><?php echo e($user->name); ?></p>
                        <p class="text-xs text-gray-400 mt-0.5"><?php echo e($user->email); ?></p>
                        <span class="inline-flex items-center gap-1 mt-1 text-[10px] font-bold px-2 py-0.5 rounded-full
                            <?php echo e($user->role === 'owner' ? 'bg-orange-100 text-orange-600' : 'bg-green-100 text-green-600'); ?>">
                            <i class="fa-solid <?php echo e($user->role === 'owner' ? 'fa-crown' : 'fa-user'); ?> text-[8px]"></i>
                            <?php echo e($user->role === 'owner' ? 'Admin / Owner' : 'Pembeli'); ?>

                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required maxlength="100"
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gray-50 focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                        <input type="email" value="<?php echo e($user->email); ?>" disabled
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-100 text-gray-400 cursor-not-allowed">
                        <p class="text-[11px] text-gray-400 mt-1"><i class="fa-solid fa-lock text-xs mr-1"></i>Email tidak dapat diubah</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor Telepon</label>
                        <input type="text" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" maxlength="20"
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white"
                            placeholder="08xxxxxxxxxx">
                    </div>
                </div>
            </div>

            \n            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-sm font-bold text-gray-900 mb-1 flex items-center gap-2">
                    <i class="fa-solid fa-location-dot text-orange-500"></i> Alamat Pengiriman
                </h2>
                <p class="text-xs text-gray-400 mb-5 flex items-center gap-1">
                    <i class="fa-solid fa-circle-info text-blue-400"></i>
                    Pengiriman hanya melayani wilayah <strong class="text-orange-600 ml-1">Kabupaten Sidoarjo</strong>.
                </p>

                <?php
                    $kecamatanSidoarjo = [
                        'Sidoarjo'     => 'Sidoarjo',
                        'Buduran'      => 'Buduran',
                        'Candi'        => 'Candi',
                        'Porong'       => 'Porong',
                        'Krembung'     => 'Krembung',
                        'Tulangan'     => 'Tulangan',
                        'Tanggulangin' => 'Tanggulangin',
                        'Jabon'        => 'Jabon',
                        'Krian'        => 'Krian',
                        'Balong Bendo' => 'Balong Bendo',
                        'Wonoayu'      => 'Wonoayu',
                        'Tarik'        => 'Tarik',
                        'Prambon'      => 'Prambon',
                        'Taman'        => 'Taman',
                        'Waru'         => 'Waru',
                        'Gedangan'     => 'Gedangan',
                        'Sedati'       => 'Sedati',
                        'Sukodono'     => 'Sukodono',
                    ];
                ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Lengkap / Nama Jalan</label>
                        <textarea name="address_street" rows="2" maxlength="300"
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white resize-none"
                            placeholder="Contoh: Jl. Kenanga No. 12, RT 03/RW 05"><?php echo e(old('address_street', $user->address_street)); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kelurahan / Desa</label>
                        <input type="text" name="address_village" value="<?php echo e(old('address_village', $user->address_village)); ?>" maxlength="100"
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white"
                            placeholder="Kelurahan Sidoklumpuk">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Kecamatan <span class="text-red-500">*</span>
                        </label>
                        <select name="address_district"
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white appearance-none">
                            <option value="">-- Pilih Kecamatan --</option>
                            <?php $__currentLoopData = $kecamatanSidoarjo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>" <?php echo e(old('address_district', $user->address_district) === $key ? 'selected' : ''); ?>>
                                    Kec. <?php echo e($label); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kota / Kabupaten</label>
                        <input type="text" value="Kabupaten Sidoarjo" disabled
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-100 text-gray-500 cursor-not-allowed">
                        <input type="hidden" name="address_city" value="Kabupaten Sidoarjo">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Provinsi</label>
                        <input type="text" value="Jawa Timur" disabled
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-100 text-gray-500 cursor-not-allowed">
                        <input type="hidden" name="address_province" value="Jawa Timur">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kode Pos</label>
                        <input type="text" name="address_postal_code" value="<?php echo e(old('address_postal_code', $user->address_postal_code)); ?>" maxlength="6"
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white"
                            placeholder="61213">
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-sm font-bold text-gray-900 mb-1 flex items-center gap-2">
                    <i class="fa-solid fa-lock text-orange-500"></i> Ubah Password
                </h2>
                <p class="text-xs text-gray-400 mb-5">Kosongkan jika tidak ingin mengganti password.</p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password Saat Ini</label>
                        <input type="password" name="current_password" autocomplete="current-password"
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white"
                            placeholder="••••••••">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password Baru</label>
                        <input type="password" name="new_password" autocomplete="new-password"
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white"
                            placeholder="Min. 8 karakter">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" autocomplete="new-password"
                            class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white"
                            placeholder="Ulangi password baru">
                    </div>
                </div>
            </div>

            
            <div class="flex items-center gap-4">
                <button type="submit"
                    class="bg-orange-600 text-white font-bold px-8 py-3 rounded-xl hover:bg-orange-700 transition-colors shadow-md shadow-orange-600/20 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
                <a href="<?php echo e(route('home')); ?>" class="text-gray-500 hover:text-gray-700 text-sm font-medium transition-colors">
                    Batal
                </a>
            </div>
        </form>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(auth()->user()->role === 'owner' ? 'layouts.admin' : 'layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/profile/edit.blade.php ENDPATH**/ ?>