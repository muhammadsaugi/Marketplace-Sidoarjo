<?php $__env->startSection('title', 'Hasil Analisis SPK Penjual'); ?>
<?php $__env->startSection('header', 'Hasil Rekomendasi Produksi AHP + SAW'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-2xl p-6 text-white border border-gray-700 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-48 h-48 bg-orange-500 rounded-full mix-blend-screen filter blur-[80px] opacity-20 animate-pulse"></div>
        <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-extrabold mb-1">Hasil Analisis Selesai</h2>
                <div class="flex flex-wrap gap-4 text-sm text-gray-300">
                    <span><i class="fa-solid fa-calendar-days text-orange-400 mr-1"></i>
                        <?php echo e(['normal'=>'Hari Normal','ramadhan'=>'Ramadhan/Lebaran','holiday'=>'Liburan/Akhir Tahun'][$metadata['season']]); ?>

                    </span>
                    <span><i class="fa-solid fa-sack-dollar text-orange-400 mr-1"></i>
                        Budget: <?php echo e(['high'=>'Tinggi','medium'=>'Sedang','low'=>'Terbatas'][$metadata['budget']]); ?>

                    </span>
                    <span><i class="fa-solid fa-boxes-stacked text-orange-400 mr-1"></i>
                        Bahan Langka: <?php echo e($metadata['scarce_material'] === 'none' ? 'Tidak Ada' : ucwords(str_replace('_',' ',$metadata['scarce_material']))); ?>

                    </span>
                </div>
            </div>
            <div class="flex items-center gap-3">
                
                <?php $cr = $metadata['consistency_ratio']; ?>
                <div class="text-center bg-white/10 rounded-xl px-4 py-2 border border-white/20">
                    <p class="text-[10px] text-gray-400 uppercase tracking-wider">AHP CR</p>
                    <p class="font-black text-lg <?php echo e($cr < 0.1 ? 'text-green-400' : 'text-red-400'); ?>"><?php echo e($cr); ?></p>
                    <p class="text-[10px] <?php echo e($cr < 0.1 ? 'text-green-500' : 'text-red-500'); ?>"><?php echo e($cr < 0.1 ? '✓ Konsisten' : '⚠ Revisi'); ?></p>
                </div>
                <a href="<?php echo e(route('admin.spk.index')); ?>" class="bg-white/10 hover:bg-white/20 text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors border border-white/20">
                    <i class="fa-solid fa-rotate-left mr-1"></i> Hitung Ulang
                </a>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-sm font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-scale-balanced text-blue-500"></i>
            Bobot Kriteria dari AHP
            <span class="text-xs font-normal text-gray-400 ml-1">(dihitung dari matriks perbandingan berpasangan Saaty)</span>
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <?php $__currentLoopData = $metadata['criteria_labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $w = $metadata['ahp_weights'][array_search($key, $metadata['criteria'])] ?? 0; ?>
            <div class="bg-blue-50 rounded-xl p-3 border border-blue-100 text-center">
                <p class="text-xs text-blue-600 font-semibold mb-1"><?php echo e($label); ?></p>
                <p class="text-2xl font-black text-blue-700"><?php echo e(round($w * 100, 1)); ?><span class="text-sm font-normal">%</span></p>
                <p class="text-[10px] text-blue-400 font-mono">W = <?php echo e(round($w, 4)); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-list-ol text-orange-500"></i>
                Ranking Prioritas Produksi (<?php echo e(count($rankings)); ?> Produk)
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-400 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-5 py-3 font-bold text-left">Rank</th>
                        <th class="px-5 py-3 font-bold text-left">Produk</th>
                        <th class="px-5 py-3 font-bold text-center">Margin</th>
                        <th class="px-5 py-3 font-bold text-center">Permintaan</th>
                        <th class="px-5 py-3 font-bold text-center">Kemudahan</th>
                        <th class="px-5 py-3 font-bold text-center">Shelf Life</th>
                        <th class="px-5 py-3 font-bold text-center">Skor V</th>
                        <th class="px-5 py-3 font-bold text-center">Rekomendasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__currentLoopData = $rankings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $colorMap = [
                            'green'  => ['row'=>'bg-green-50/30','badge'=>'bg-green-100 text-green-700 border-green-200'],
                            'blue'   => ['row'=>'bg-blue-50/20','badge'=>'bg-blue-100 text-blue-700 border-blue-200'],
                            'yellow' => ['row'=>'','badge'=>'bg-yellow-100 text-yellow-700 border-yellow-200'],
                            'red'    => ['row'=>'bg-red-50/20','badge'=>'bg-red-100 text-red-600 border-red-200'],
                        ];
                        $color = $colorMap[$item['label']['color']] ?? $colorMap['blue'];
                    ?>
                    <tr class="hover:bg-gray-50/50 transition-colors <?php echo e($color['row']); ?>">
                        <td class="px-5 py-4">
                            <div class="w-8 h-8 rounded-full <?php echo e($item['label']['color'] === 'green' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'); ?> flex items-center justify-center font-black text-sm">
                                <?php echo e($item['rank']); ?>

                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg overflow-hidden bg-gray-100 shrink-0 border border-gray-200">
                                    <?php
                                        $imageUrl = $item['product']->image;
                                        if ($imageUrl && !Str::startsWith($imageUrl, ['http://', 'https://'])) {
                                            $imageUrl = Storage::url($imageUrl);
                                        }
                                    ?>
                                    <img src="<?php echo e($imageUrl ?? 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=80'); ?>"
                                        class="w-full h-full object-cover" alt="<?php echo e($item['product']->name); ?>">
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 text-sm"><?php echo e($item['product']->name); ?></p>
                                    <p class="text-xs text-gray-400">Stok: <?php echo e($item['product']->stock); ?> pcs</p>
                                </div>
                            </div>
                        </td>
                        
                        <?php $__currentLoopData = $metadata['criteria']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="px-5 py-4 text-center">
                            <div class="flex justify-center gap-0.5">
                                <?php for($d = 1; $d <= 5; $d++): ?>
                                <div class="w-2 h-2 rounded-full <?php echo e($d <= $item['row_values'][$c] ? 'bg-orange-400' : 'bg-gray-200'); ?>"></div>
                                <?php endfor; ?>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-0.5 font-mono"><?php echo e($item['row_values'][$c]); ?>/5</p>
                        </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <td class="px-5 py-4 text-center">
                            <div class="font-black text-gray-900 font-mono"><?php echo e($item['score']); ?></div>
                            <div class="w-full bg-gray-100 rounded-full h-1.5 mt-1">
                                <div class="h-1.5 rounded-full bg-orange-400" style="width: <?php echo e($item['score_pct']); ?>%"></div>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-0.5"><?php echo e($item['score_pct']); ?>%</p>
                        </td>
                        
                        <td class="px-5 py-4 text-center">
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold px-2.5 py-1.5 rounded-lg border <?php echo e($color['badge']); ?> whitespace-nowrap">
                                <i class="fa-solid <?php echo e($item['label']['icon']); ?> text-[9px]"></i>
                                <?php echo e($item['label']['text']); ?>

                            </span>
                            <p class="text-[10px] text-gray-400 mt-1 leading-tight max-w-[120px] mx-auto"><?php echo e($item['label']['desc']); ?></p>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <button onclick="toggleAhp()" class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 transition-colors border-b border-gray-100">
            <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-table text-purple-500"></i>
                Transparansi Matriks AHP & Normalisasi SAW (Top 5)
            </h3>
            <i id="ahpChevron" class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
        </button>

        <div id="ahpContent" class="hidden p-6 space-y-6">

            
            <div class="overflow-x-auto">
                <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Matriks Perbandingan Berpasangan AHP (<?php echo e(ucfirst($metadata['season'])); ?>)</h4>
                <table class="text-xs border-collapse">
                    <thead>
                        <tr>
                            <th class="p-2 border border-gray-200 bg-gray-50 text-gray-500"></th>
                            <?php $__currentLoopData = $metadata['criteria_labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th class="p-2 border border-gray-200 bg-gray-50 text-gray-600 font-bold whitespace-nowrap"><?php echo e($label); ?></th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $metadata['ahp_matrix']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="p-2 border border-gray-200 bg-gray-50 font-bold text-gray-600 whitespace-nowrap">
                                <?php echo e(array_values($metadata['criteria_labels'])[$i] ?? "C".($i+1)); ?>

                            </td>
                            <?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td class="p-2 border border-gray-200 text-center font-mono text-blue-700">
                                <?php echo e(is_float($val) ? round($val, 3) : $val); ?>

                            </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            
            <div class="overflow-x-auto">
                <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">
                    Matriks Normalisasi SAW — r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>)
                </h4>
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="p-2 text-left text-gray-500 font-bold">Alternatif</th>
                            <?php $__currentLoopData = $metadata['criteria_labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th class="p-2 text-center text-gray-500 font-bold"><?php echo e($label); ?></th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <th class="p-2 text-center text-green-600 font-bold">Skor V_i</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = array_slice($rankings, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b border-gray-50 hover:bg-gray-50">
                            <td class="p-2 font-medium text-gray-800 max-w-[140px] truncate">
                                A<?php echo e($item['rank']); ?>. <?php echo e($item['product']->name); ?>

                            </td>
                            <?php $__currentLoopData = $metadata['criteria']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td class="p-2 text-center font-mono text-blue-600"><?php echo e($item['row_norm'][$c]); ?></td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <td class="p-2 text-center font-black font-mono text-green-700"><?php echo e($item['score']); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-xs font-mono text-gray-600">
                <p class="font-bold text-gray-800 mb-2">Rumus Hybrid AHP + SAW:</p>
                <p>1. AHP → W<sub>j</sub> = normalize(kolom j) → rata-rata baris</p>
                <p class="mt-1">2. SAW → r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>)</p>
                <p class="mt-1">3. V<sub>i</sub> = Σ (W<sub>j</sub> × r<sub>ij</sub>) → ranking produksi</p>
            </div>
        </div>
    </div>

</div>

<script>
    function toggleAhp() {
        const content = document.getElementById('ahpContent');
        const chevron = document.getElementById('ahpChevron');
        const hidden  = content.classList.contains('hidden');
        content.classList.toggle('hidden', !hidden);
        chevron.style.transform = hidden ? 'rotate(180deg)' : '';
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/admin/spk_seller/result.blade.php ENDPATH**/ ?>