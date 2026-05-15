<?php $__env->startSection('title', 'Hasil Rekomendasi SPK SAW'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-900 min-h-screen py-10 relative overflow-hidden">

    
    <div class="absolute inset-0 overflow-hidden z-0 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[35%] h-[35%] bg-orange-600 rounded-full mix-blend-screen filter blur-[100px] opacity-20 animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[35%] h-[35%] bg-blue-600 rounded-full mix-blend-screen filter blur-[100px] opacity-15 animate-pulse" style="animation-delay:2s"></div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        
        <div class="text-center mb-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-orange-400 text-sm font-bold mb-4 border border-white/20">
                <i class="fa-solid fa-microchip"></i> ALGORITMA SAW SELESAI DIPROSES
            </span>
            <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-3">Hasil Rekomendasi Anda</h1>
            <p class="text-gray-400">
                Dievaluasi dari <strong class="text-white"><?php echo e($metadata['total_products_evaluated']); ?> produk</strong>
                menggunakan metode <strong class="text-orange-400">Simple Additive Weighting (SAW)</strong>
            </p>
        </div>

        <?php if(empty($results)): ?>
        <div class="text-center py-16 bg-white/5 rounded-3xl border border-white/10">
            <i class="fa-solid fa-box-open text-5xl text-gray-500 mb-4 block"></i>
            <p class="text-gray-400">Tidak ada produk yang cocok dengan preferensi Anda saat ini.</p>
            <a href="<?php echo e(route('spk_buyer.index')); ?>" class="mt-4 inline-block bg-orange-600 text-white font-bold px-6 py-3 rounded-xl hover:bg-orange-700 transition-colors">
                Coba Lagi
            </a>
        </div>
        <?php else: ?>

        
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 mb-8 flex flex-wrap gap-4 text-sm">
            <div class="text-gray-400">
                <span class="text-gray-500">Porsi:</span>
                <strong class="text-orange-400 ml-1">
                    <?php echo e(['1'=>'Sendiri (1 org)','3'=>'Berdua/Bertiga','5'=>'Keluarga (4+ org)'][$metadata['input']['portion']] ?? '-'); ?>

                </strong>
            </div>
            <div class="text-gray-400">·
                <span class="text-gray-500 ml-2">Rasa:</span>
                <strong class="text-orange-400 ml-1">
                    <?php echo e(['1'=>'Ringan/Manis','3'=>'Sedang/Gurih','5'=>'Sangat Kuat'][$metadata['input']['taste']] ?? '-'); ?>

                </strong>
            </div>
            <div class="text-gray-400">·
                <span class="text-gray-500 ml-2">Kesehatan:</span>
                <strong class="text-orange-400 ml-1">
                    <?php echo e(['none'=>'Tidak Ada','low_sugar'=>'Rendah Gula','low_salt'=>'Rendah Garam'][$metadata['input']['health']] ?? '-'); ?>

                </strong>
            </div>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <?php $__currentLoopData = array_slice($results, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $isTop = $item['rank'] === 1; ?>
            <div class="relative bg-white/5 border <?php echo e($isTop ? 'border-orange-500/60 shadow-[0_0_30px_rgba(249,115,22,0.2)]' : 'border-white/10'); ?> rounded-3xl overflow-hidden group hover:border-orange-500/40 transition-all duration-300">

                <?php if($isTop): ?>
                <div class="absolute top-0 left-0 right-0 bg-gradient-to-r from-orange-600 to-red-500 text-white text-xs font-bold text-center py-1.5 tracking-wider">
                    <i class="fa-solid fa-crown mr-1"></i> PALING COCOK UNTUK ANDA
                </div>
                <?php endif; ?>

                <div class="pt-<?php echo e($isTop ? '10' : '6'); ?> px-6 pb-6">
                    
                    <div class="w-full h-40 rounded-2xl overflow-hidden bg-gray-800 mb-5">
                        <img src="<?php echo e($item['product']->image ?? 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=400'); ?>"
                            alt="<?php echo e(e($item['product']->name)); ?>"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>

                    
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold <?php echo e($isTop ? 'text-orange-400' : 'text-gray-500'); ?> uppercase tracking-wider">
                            #<?php echo e($item['rank']); ?> <?php echo e($item['product']->category->name ?? ''); ?>

                        </span>
                        <span class="text-xs font-mono <?php echo e($isTop ? 'text-orange-400 bg-orange-900/40' : 'text-gray-400 bg-white/5'); ?> px-2 py-1 rounded-full border border-white/10">
                            V = <?php echo e($item['score']); ?>

                        </span>
                    </div>

                    <h3 class="text-base font-bold text-white mb-2 leading-tight"><?php echo e($item['product']->name); ?></h3>

                    
                    <div class="mb-4">
                        <div class="flex justify-between text-xs text-gray-400 mb-1">
                            <span>Skor Kecocokan</span>
                            <span class="font-bold <?php echo e($isTop ? 'text-orange-400' : 'text-gray-300'); ?>"><?php echo e($item['score_pct']); ?>%</span>
                        </div>
                        <div class="w-full bg-white/10 rounded-full h-2">
                            <div class="h-2 rounded-full <?php echo e($isTop ? 'bg-gradient-to-r from-orange-500 to-red-500' : 'bg-white/30'); ?> transition-all duration-1000"
                                 style="width: <?php echo e($item['score_pct']); ?>%"></div>
                        </div>
                    </div>

                    
                    <div class="grid grid-cols-2 gap-2 mb-5 text-[10px]">
                        <?php
                            $criteriaLabels = [
                                'serving_size' => ['icon'=>'fa-users','label'=>'Porsi'],
                                'taste_level'  => ['icon'=>'fa-pepper-hot','label'=>'Rasa'],
                                'sugar_level'  => ['icon'=>'fa-cubes-stacked','label'=>'Gula'],
                                'salt_level'   => ['icon'=>'fa-spoon','label'=>'Garam'],
                            ];
                        ?>
                        <?php $__currentLoopData = $criteriaLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white/5 rounded-lg px-2 py-1.5 flex items-center gap-1.5">
                            <i class="fa-solid <?php echo e($meta['icon']); ?> text-gray-500 text-[9px]"></i>
                            <span class="text-gray-400"><?php echo e($meta['label']); ?>:</span>
                            <span class="font-bold text-white ml-auto"><?php echo e($item['row_values'][$key]); ?>/5</span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-orange-400 font-black text-lg">Rp<?php echo e(number_format($item['product']->price, 0, ',', '.')); ?></span>
                        <a href="<?php echo e(route('products.show', $item['product']->id)); ?>"
                            class="bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition-colors">
                            Lihat Produk
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden mb-8">
            <button onclick="toggleMatrix()" class="w-full flex items-center justify-between p-5 text-left hover:bg-white/5 transition-colors">
                <div>
                    <h2 class="text-base font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-table text-blue-400"></i> Transparansi Perhitungan SAW
                    </h2>
                    <p class="text-xs text-gray-400 mt-0.5">Klik untuk melihat matriks keputusan & normalisasi (Top 5)</p>
                </div>
                <i id="matrixChevron" class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
            </button>

            <div id="matrixContent" class="hidden px-5 pb-6">

                
                <div class="mb-6">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Bobot Kriteria (W)</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <?php $__currentLoopData = $metadata['weights']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $criterion => $weight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white/5 rounded-xl p-3 text-center border border-white/5">
                            <p class="text-[10px] text-gray-400 mb-1"><?php echo e(str_replace('_',' ', ucfirst($criterion))); ?></p>
                            <p class="text-lg font-black text-blue-400"><?php echo e($weight); ?></p>
                            <p class="text-[10px] text-gray-500"><?php echo e($weight * 100); ?>%</p>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                
                <div class="mb-6 overflow-x-auto">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Matriks Keputusan (X)</h3>
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="text-left py-2 pr-4 text-gray-500 font-bold">Produk (Alternatif)</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">Porsi (C1)</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">Rasa (C2)</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">Gula (C3)</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">Garam (C4)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="border-b border-white/5 hover:bg-white/5">
                                <td class="py-2 pr-4 text-white font-medium truncate max-w-[160px]">
                                    A<?php echo e($item['rank']); ?>. <?php echo e($item['product']->name); ?>

                                </td>
                                <?php $__currentLoopData = $metadata['criteria']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center py-2 px-3 text-orange-300 font-mono"><?php echo e($item['row_values'][$c]); ?></td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                
                <div class="mb-6 overflow-x-auto">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">
                        Matriks Normalisasi (R) — r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>)
                    </h3>
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="text-left py-2 pr-4 text-gray-500 font-bold">Alternatif</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">r_C1</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">r_C2</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">r_C3</th>
                                <th class="text-center py-2 px-3 text-gray-500 font-bold">r_C4</th>
                                <th class="text-center py-2 px-3 text-green-400 font-bold">Skor V</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="border-b border-white/5 hover:bg-white/5">
                                <td class="py-2 pr-4 text-white font-medium truncate max-w-[140px]">
                                    A<?php echo e($item['rank']); ?>.
                                </td>
                                <?php $__currentLoopData = $metadata['criteria']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center py-2 px-3 text-blue-300 font-mono"><?php echo e($item['row_norm'][$c]); ?></td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center py-2 px-3 font-black font-mono text-green-400"><?php echo e($item['score']); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                
                <div class="bg-gray-900/50 border border-white/10 rounded-xl p-4 text-xs font-mono text-gray-400">
                    <p class="text-gray-300 font-bold mb-2">Rumus Skor Akhir SAW:</p>
                    <p>V<sub>i</sub> = Σ (W<sub>j</sub> × r<sub>ij</sub>)</p>
                    <p class="mt-1">= (0.35 × r_C1) + (0.30 × r_C2) + (0.20 × r_C3) + (0.15 × r_C4)</p>
                </div>
            </div>
        </div>

        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo e(route('spk_buyer.index')); ?>"
                class="bg-white/10 text-white font-bold px-8 py-3.5 rounded-xl hover:bg-white/20 transition-colors flex items-center justify-center gap-2 border border-white/10">
                <i class="fa-solid fa-rotate-left"></i> Ubah Preferensi
            </a>
            <a href="<?php echo e(route('products.index')); ?>"
                class="bg-orange-600 text-white font-bold px-8 py-3.5 rounded-xl hover:bg-orange-700 transition-colors flex items-center justify-center gap-2 shadow-lg shadow-orange-600/30">
                <i class="fa-solid fa-store"></i> Lihat Semua Produk
            </a>
        </div>
        <?php endif; ?>

    </div>
</div>

<script>
    function toggleMatrix() {
        const content  = document.getElementById('matrixContent');
        const chevron  = document.getElementById('matrixChevron');
        const isHidden = content.classList.contains('hidden');
        content.classList.toggle('hidden', !isHidden);
        chevron.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/spk/buyer/result.blade.php ENDPATH**/ ?>