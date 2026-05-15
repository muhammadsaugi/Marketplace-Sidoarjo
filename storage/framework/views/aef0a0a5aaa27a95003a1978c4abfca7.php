<?php $__env->startSection('title', 'Sistem Rekomendasi Penjual (SPK)'); ?>
<?php $__env->startSection('header', 'Analisis Target Produksi (SPK)'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto space-y-6">
    
    <!-- Banner Info -->
    <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-3xl p-8 text-white relative overflow-hidden shadow-lg border border-gray-700">
        <!-- Dekorasi Background -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500 rounded-full mix-blend-screen filter blur-[80px] opacity-30 animate-pulse"></div>
        <div class="absolute bottom-0 right-32 w-64 h-64 bg-blue-500 rounded-full mix-blend-screen filter blur-[80px] opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
            <div class="w-24 h-24 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/20 shadow-inner shrink-0">
                <i class="fa-solid fa-microchip text-5xl text-orange-400 drop-shadow-md"></i>
            </div>
            <div>
                <h2 class="text-3xl font-extrabold mb-2 tracking-tight">Kalkulator Produksi AI</h2>
                <p class="text-gray-300 leading-relaxed text-sm max-w-2xl">Sistem pendukung keputusan (SPK) ini menggunakan algoritma campuran <span class="font-bold text-orange-400">AHP (Analytical Hierarchy Process)</span> dan <span class="font-bold text-orange-400">SAW (Simple Additive Weighting)</span>. Masukkan parameter terkini Anda, dan biarkan AI memprediksi produk mana yang harus diprioritaskan untuk diproduksi bulan ini.</p>
            </div>
        </div>
    </div>

    <!-- Form Parameter -->
    <form action="<?php echo e(route('admin.spk.calculate')); ?>" method="POST" class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
        <?php echo csrf_field(); ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Parameter 1: Musim / Momen -->
            <div class="space-y-4">
                <h3 class="font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-calendar-days text-orange-500"></i> Musim / Momen Saat Ini
                </h3>
                <p class="text-xs text-gray-500 mb-3">Musim akan mengubah bobot kriteria permintaan secara otomatis.</p>
                
                <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-orange-50/50 transition-colors has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                    <input type="radio" name="season" value="normal" class="text-orange-600 focus:ring-orange-500 w-5 h-5" required checked>
                    <div>
                        <span class="block font-bold text-gray-900">Hari Normal</span>
                        <span class="text-xs text-gray-500">Penjualan stabil harian</span>
                    </div>
                </label>
                <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-orange-50/50 transition-colors has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                    <input type="radio" name="season" value="ramadhan" class="text-orange-600 focus:ring-orange-500 w-5 h-5">
                    <div>
                        <span class="block font-bold text-gray-900">Ramadhan / Lebaran</span>
                        <span class="text-xs text-gray-500">Prioritas produk porsi keluarga & parsel</span>
                    </div>
                </label>
                <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-orange-50/50 transition-colors has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                    <input type="radio" name="season" value="holiday" class="text-orange-600 focus:ring-orange-500 w-5 h-5">
                    <div>
                        <span class="block font-bold text-gray-900">Libur Sekolah / Akhir Tahun</span>
                        <span class="text-xs text-gray-500">Prioritas produk tahan lama untuk buah tangan</span>
                    </div>
                </label>
            </div>

            <!-- Parameter Kanan: Budget & Bahan Baku -->
            <div class="space-y-6">
                
                <div class="space-y-3">
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-sack-dollar text-orange-500"></i> Kapasitas Budget Produksi
                    </h3>
                    <select name="budget" class="w-full border-gray-200 rounded-xl focus:ring-orange-500 py-3 px-4 text-sm font-medium text-gray-700 bg-gray-50">
                        <option value="high">Tinggi (Bebas Produksi Skala Besar)</option>
                        <option value="medium" selected>Sedang (Produksi Sesuai Permintaan Menengah)</option>
                        <option value="low">Terbatas (Prioritas Produk Margin Tinggi Saja)</option>
                    </select>
                </div>

                <div class="space-y-3">
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-boxes-stacked text-orange-500"></i> Kelangkaan Bahan Baku (Opsional)
                    </h3>
                    <p class="text-xs text-gray-500">Pilih bahan baku yang saat ini sulit didapatkan di pasar agar algoritma menghindari rekomendasi produk terkait.</p>
                    <select name="scarce_material" class="w-full border-gray-200 rounded-xl focus:ring-orange-500 py-3 px-4 text-sm font-medium text-gray-700 bg-gray-50">
                        <option value="none" selected>Semua Bahan Tersedia Normal</option>
                        <option value="ikan_bandeng">Ikan Bandeng</option>
                        <option value="udang">Udang (Bahan Petis/Kerupuk)</option>
                        <option value="tepung">Tepung Terigu Khusus</option>
                    </select>
                </div>
            </div>

        </div>

        <hr class="border-gray-100 my-8">

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-gray-400 font-medium italic">
                <i class="fa-solid fa-lock text-orange-400"></i> Algoritma akan menghitung Cost/Benefit rasio berdasarkan database 1 bulan terakhir.
            </p>
            <button type="submit" class="w-full sm:w-auto bg-gray-900 text-white font-bold px-8 py-4 rounded-xl hover:bg-black focus:ring-4 focus:ring-gray-300 transition-all shadow-lg flex items-center justify-center gap-2 group">
                <i class="fa-solid fa-wand-magic-sparkles text-orange-400 group-hover:animate-pulse"></i> Mulai Analisis SPK
            </button>
        </div>

    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/admin/spk_seller/index.blade.php ENDPATH**/ ?>