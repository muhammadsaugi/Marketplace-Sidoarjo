<?php $__env->startSection('title', 'Tentang Kami — Warisan Rasa Pesisir Delta'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white overflow-hidden">
    
    <section class="relative py-20 lg:py-32 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2 space-y-6">
                    <span class="inline-block py-1.5 px-4 rounded-full bg-orange-100 text-orange-700 text-xs font-black uppercase tracking-widest">Sejarah & Tradisi</span>
                    <h1 class="text-4xl lg:text-6xl font-black text-gray-900 leading-tight tracking-tighter">
                        Menjaga Warisan <span class="text-orange-600">Rasa Otentik</span> Sidoarjo.
                    </h1>
                    <p class="text-lg text-gray-600 leading-relaxed max-w-xl">
                        <?php echo e($setting->store_description ?? 'Sidoarjo Heritage lahir dari keinginan untuk mengangkat potensi luar biasa para pengrajin oleh-oleh di pesisir Delta Sidoarjo ke kancah digital.'); ?>

                    </p>
                    <div class="flex flex-wrap gap-8 pt-4">
                        <div>
                            <p class="text-3xl font-black text-gray-900">100%</p>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Produk Lokal</p>
                        </div>
                        <div class="w-px h-12 bg-gray-200"></div>
                        <div>
                            <p class="text-3xl font-black text-gray-900">50+</p>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Mitra UMKM</p>
                        </div>
                        <div class="w-px h-12 bg-gray-200"></div>
                        <div>
                            <p class="text-3xl font-black text-gray-900">24/7</p>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Layanan Online</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 relative">
                    <div class="absolute -inset-4 bg-orange-200/50 rounded-[3rem] rotate-3 blur-2xl"></div>
                    <img src="https://images.unsplash.com/photo-1555503460-23a77608f644?auto=format&fit=crop&w=800&q=80" 
                        class="relative rounded-[2.5rem] shadow-2xl w-full h-[500px] object-cover border-8 border-white" 
                        alt="Proses Pembuatan Oleh-oleh">
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="space-y-4">
                    <div class="w-14 h-14 bg-gray-900 text-white rounded-2xl flex items-center justify-center text-2xl shadow-xl">
                        <i class="fa-solid fa-seedling"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 uppercase tracking-tight">Kualitas Alami</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Kami hanya mengkurasi produk yang menggunakan bahan baku segar dari hasil laut dan tambak Sidoarjo tanpa pengawet buatan yang berlebihan.
                    </p>
                </div>
                <div class="space-y-4">
                    <div class="w-14 h-14 bg-orange-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-xl">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 uppercase tracking-tight">Pemberdayaan UMKM</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Setiap transaksi Anda adalah dukungan nyata bagi kelangsungan ekonomi para pengrajin tradisional dan nelayan di wilayah Sidoarjo.
                    </p>
                </div>
                <div class="space-y-4">
                    <div class="w-14 h-14 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-xl">
                        <i class="fa-solid fa-microchip"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 uppercase tracking-tight">Inovasi Digital</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Menghadirkan pengalaman belanja modern dengan sistem rekomendasi pintar (AI) untuk membantu Anda memilih produk yang paling sesuai selera.
                    </p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[3rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex flex-col lg:flex-row">
                    <div class="lg:w-1/2 p-10 lg:p-20 space-y-10">
                        <div>
                            <h2 class="text-3xl font-black text-gray-900 mb-2 uppercase tracking-tighter">Kunjungi Galeri Kami</h2>
                            <p class="text-gray-400 font-medium">Kami terbuka untuk kunjungan dan tester produk secara langsung.</p>
                        </div>
                        
                        <div class="space-y-8">
                            <div class="flex gap-6">
                                <div class="w-12 h-12 shrink-0 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400 group-hover:bg-orange-600 transition-colors">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Alamat</h4>
                                    <p class="text-sm font-bold text-gray-800 leading-relaxed"><?php echo e($setting->store_address ?? 'Jl. Pahlawan No. 1, Sidoarjo, Jawa Timur'); ?></p>
                                </div>
                            </div>
                            <div class="flex gap-6">
                                <div class="w-12 h-12 shrink-0 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">WhatsApp / Telepon</h4>
                                    <p class="text-sm font-bold text-gray-800"><?php echo e($setting->store_phone ?? '0812-3456-7890'); ?></p>
                                </div>
                            </div>
                            <div class="flex gap-6">
                                <div class="w-12 h-12 shrink-0 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Email Resmi</h4>
                                    <p class="text-sm font-bold text-gray-800"><?php echo e($setting->store_email ?? 'info@sidoarjoheritage.com'); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6">
                            <a href="https://wa.me/<?php echo e($setting->store_phone); ?>" target="_blank" 
                                class="inline-flex items-center gap-3 bg-gray-900 text-white px-10 py-4 rounded-2xl font-black text-sm hover:bg-black transition-all shadow-xl shadow-gray-900/20">
                                <i class="fa-brands fa-whatsapp text-lg"></i> HUBUNGI KAMI
                            </a>
                        </div>
                    </div>
                    
                    <div class="lg:w-1/2 bg-gray-100 min-h-[400px]">
                        <?php if($setting && $setting->google_maps_embed): ?>
                            <?php echo $setting->google_maps_embed; ?>

                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center p-10 text-center">
                                <div>
                                    <i class="fa-solid fa-map-marked-alt text-5xl text-gray-300 mb-4 block"></i>
                                    <p class="text-gray-400 text-sm italic font-medium">Peta belum dikonfigurasi oleh admin.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-24">
        <div class="max-w-4xl mx-auto px-4 text-center space-y-8">
            <h2 class="text-4xl font-black text-gray-900 tracking-tighter">Siap Menikmati Kelezatan Delta?</h2>
            <p class="text-gray-500 leading-relaxed">Jelajahi ratusan produk pilihan kami dan temukan rasa yang akan membuat Anda rindu kembali ke Sidoarjo.</p>
            <div class="flex justify-center gap-4">
                <a href="<?php echo e(route('products.index')); ?>" class="bg-orange-600 text-white px-10 py-4 rounded-2xl font-black text-sm hover:bg-orange-700 transition-all shadow-xl shadow-orange-600/30">
                    LIHAT KATALOG PRODUK
                </a>
            </div>
        </div>
    </section>
</div>

<style>
    /* Styling iframe agar responsif dan memenuhi kontainer */
    iframe {
        width: 100% !important;
        height: 100% !important;
        border: 0;
        min-height: 450px;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/about.blade.php ENDPATH**/ ?>