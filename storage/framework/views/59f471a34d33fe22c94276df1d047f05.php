<?php $__env->startSection('title', 'Rekomendasi Pintar AI'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-900 min-h-[calc(100vh-80px)] py-12 relative overflow-hidden flex flex-col justify-center">
    
    <!-- Dekorasi Latar Belakang AI -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-orange-600 rounded-full mix-blend-screen filter blur-[100px] opacity-30 animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-blue-600 rounded-full mix-blend-screen filter blur-[100px] opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute top-[40%] left-[30%] w-[20%] h-[20%] bg-purple-600 rounded-full mix-blend-screen filter blur-[80px] opacity-20 animate-pulse" style="animation-delay: 1s;"></div>
    </div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        
        <!-- Header Text -->
        <div class="text-center mb-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-orange-400 text-sm font-bold tracking-wider mb-4 border border-white/20 backdrop-blur-md">
                <i class="fa-solid fa-microchip"></i> SIDOARJO HERITAGE AI
            </span>
            <h1 class="text-3xl md:text-5xl font-extrabold text-white mb-4 tracking-tight">Rekomendasi Pintar</h1>
            <p class="text-gray-400 text-lg">Jawab 3 pertanyaan singkat ini, dan biarkan algoritma kami mencarikan oleh-oleh yang 100% cocok untuk Anda.</p>
        </div>

        <!-- Wadah Wizard Kaca (Glassmorphism) -->
        <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-6 md:p-10 shadow-2xl relative">
            
            <!-- Progress Bar -->
            <div class="mb-8 relative">
                <div class="overflow-hidden h-2 mb-4 text-xs flex rounded-full bg-white/10">
                    <div id="progressBar" style="width: 33%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-gradient-to-r from-orange-500 to-orange-400 transition-all duration-500"></div>
                </div>
                <div class="flex justify-between text-xs font-bold text-gray-400 uppercase tracking-wider">
                    <span id="stepLabel1" class="text-orange-400">Langkah 1</span>
                    <span id="stepLabel2">Langkah 2</span>
                    <span id="stepLabel3">Langkah 3</span>
                </div>
            </div>

            <form action="<?php echo e(route('spk_buyer.calculate')); ?>" method="POST" id="spkForm">
                <?php echo csrf_field(); ?>
                
                <!-- STEP 1: PORSI -->
                <div id="step1" class="step-container transition-all duration-500 transform translate-x-0 opacity-100">
                    <h2 class="text-2xl font-bold text-white mb-6 text-center">Berapa porsi yang Anda butuhkan?</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Opsi 1 -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="portion" value="1" class="peer sr-only" required>
                            <div class="p-6 rounded-2xl border-2 border-white/10 bg-white/5 text-center peer-checked:border-orange-500 peer-checked:bg-orange-500/20 hover:bg-white/10 transition-all">
                                <i class="fa-solid fa-user text-3xl text-gray-400 mb-3 group-hover:text-white peer-checked:text-orange-400"></i>
                                <h3 class="text-white font-bold mb-1">Sendiri</h3>
                                <p class="text-gray-400 text-xs">Camilan personal</p>
                            </div>
                            <div class="absolute top-3 right-3 hidden peer-checked:block text-orange-500">
                                <i class="fa-solid fa-circle-check text-xl"></i>
                            </div>
                        </label>
                        <!-- Opsi 2 -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="portion" value="3" class="peer sr-only">
                            <div class="p-6 rounded-2xl border-2 border-white/10 bg-white/5 text-center peer-checked:border-orange-500 peer-checked:bg-orange-500/20 hover:bg-white/10 transition-all">
                                <i class="fa-solid fa-user-group text-3xl text-gray-400 mb-3 group-hover:text-white peer-checked:text-orange-400"></i>
                                <h3 class="text-white font-bold mb-1">Berdua / Bertiga</h3>
                                <p class="text-gray-400 text-xs">Porsi sedang</p>
                            </div>
                            <div class="absolute top-3 right-3 hidden peer-checked:block text-orange-500">
                                <i class="fa-solid fa-circle-check text-xl"></i>
                            </div>
                        </label>
                        <!-- Opsi 3 -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="portion" value="5" class="peer sr-only">
                            <div class="p-6 rounded-2xl border-2 border-white/10 bg-white/5 text-center peer-checked:border-orange-500 peer-checked:bg-orange-500/20 hover:bg-white/10 transition-all">
                                <i class="fa-solid fa-users text-3xl text-gray-400 mb-3 group-hover:text-white peer-checked:text-orange-400"></i>
                                <h3 class="text-white font-bold mb-1">Keluarga</h3>
                                <p class="text-gray-400 text-xs">Porsi besar (4+ orang)</p>
                            </div>
                            <div class="absolute top-3 right-3 hidden peer-checked:block text-orange-500">
                                <i class="fa-solid fa-circle-check text-xl"></i>
                            </div>
                        </label>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="button" onclick="nextStep(2)" class="bg-white text-gray-900 font-bold py-3 px-8 rounded-xl hover:bg-gray-100 transition-colors flex items-center gap-2">
                            Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: RASA -->
                <div id="step2" class="step-container hidden transition-all duration-500 transform translate-x-8 opacity-0">
                    <h2 class="text-2xl font-bold text-white mb-6 text-center">Seberapa kuat rasa/kepedasan yang disukai?</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Opsi 1 -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="taste" value="1" class="peer sr-only" required>
                            <div class="p-6 rounded-2xl border-2 border-white/10 bg-white/5 text-center peer-checked:border-orange-500 peer-checked:bg-orange-500/20 hover:bg-white/10 transition-all">
                                <i class="fa-solid fa-leaf text-3xl text-gray-400 mb-3 group-hover:text-white peer-checked:text-orange-400"></i>
                                <h3 class="text-white font-bold mb-1">Ringan / Manis</h3>
                                <p class="text-gray-400 text-xs">Tidak pedas sama sekali</p>
                            </div>
                            <div class="absolute top-3 right-3 hidden peer-checked:block text-orange-500">
                                <i class="fa-solid fa-circle-check text-xl"></i>
                            </div>
                        </label>
                        <!-- Opsi 2 -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="taste" value="3" class="peer sr-only">
                            <div class="p-6 rounded-2xl border-2 border-white/10 bg-white/5 text-center peer-checked:border-orange-500 peer-checked:bg-orange-500/20 hover:bg-white/10 transition-all">
                                <i class="fa-solid fa-pepper-hot text-3xl text-gray-400 mb-3 group-hover:text-white peer-checked:text-orange-400"></i>
                                <h3 class="text-white font-bold mb-1">Sedang / Gurih</h3>
                                <p class="text-gray-400 text-xs">Ada sedikit sensasi pedas</p>
                            </div>
                            <div class="absolute top-3 right-3 hidden peer-checked:block text-orange-500">
                                <i class="fa-solid fa-circle-check text-xl"></i>
                            </div>
                        </label>
                        <!-- Opsi 3 -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="taste" value="5" class="peer sr-only">
                            <div class="p-6 rounded-2xl border-2 border-white/10 bg-white/5 text-center peer-checked:border-red-500 peer-checked:bg-red-500/20 hover:bg-white/10 transition-all">
                                <div class="flex justify-center mb-3 text-gray-400 group-hover:text-white peer-checked:text-red-500 transition-colors">
                                    <i class="fa-solid fa-fire text-3xl"></i>
                                </div>
                                <h3 class="text-white font-bold mb-1">Sangat Kuat / Pedas</h3>
                                <p class="text-gray-400 text-xs">Pecinta rasa ekstrim</p>
                            </div>
                            <div class="absolute top-3 right-3 hidden peer-checked:block text-red-500">
                                <i class="fa-solid fa-circle-check text-xl"></i>
                            </div>
                        </label>
                    </div>

                    <div class="mt-8 flex justify-between">
                        <button type="button" onclick="prevStep(1)" class="bg-white/10 text-white font-bold py-3 px-6 rounded-xl hover:bg-white/20 transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-arrow-left"></i> Kembali
                        </button>
                        <button type="button" onclick="nextStep(3)" class="bg-white text-gray-900 font-bold py-3 px-8 rounded-xl hover:bg-gray-100 transition-colors flex items-center gap-2">
                            Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 3: KESEHATAN -->
                <div id="step3" class="step-container hidden transition-all duration-500 transform translate-x-8 opacity-0">
                    <h2 class="text-2xl font-bold text-white mb-6 text-center">Apakah ada preferensi kesehatan?</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Opsi 1 -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="health" value="none" class="peer sr-only" required checked>
                            <div class="p-6 rounded-2xl border-2 border-white/10 bg-white/5 text-center peer-checked:border-orange-500 peer-checked:bg-orange-500/20 hover:bg-white/10 transition-all h-full">
                                <i class="fa-solid fa-face-smile text-3xl text-gray-400 mb-3 group-hover:text-white peer-checked:text-orange-400"></i>
                                <h3 class="text-white font-bold mb-1">Tidak Ada</h3>
                                <p class="text-gray-400 text-xs">Bebas makan apa saja</p>
                            </div>
                            <div class="absolute top-3 right-3 hidden peer-checked:block text-orange-500">
                                <i class="fa-solid fa-circle-check text-xl"></i>
                            </div>
                        </label>
                        <!-- Opsi 2 -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="health" value="low_sugar" class="peer sr-only">
                            <div class="p-6 rounded-2xl border-2 border-white/10 bg-white/5 text-center peer-checked:border-orange-500 peer-checked:bg-orange-500/20 hover:bg-white/10 transition-all h-full">
                                <i class="fa-solid fa-cubes-stacked text-3xl text-gray-400 mb-3 group-hover:text-white peer-checked:text-orange-400"></i>
                                <h3 class="text-white font-bold mb-1">Rendah Gula</h3>
                                <p class="text-gray-400 text-xs">Hindari manisan berlebih</p>
                            </div>
                            <div class="absolute top-3 right-3 hidden peer-checked:block text-orange-500">
                                <i class="fa-solid fa-circle-check text-xl"></i>
                            </div>
                        </label>
                        <!-- Opsi 3 -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="health" value="low_salt" class="peer sr-only">
                            <div class="p-6 rounded-2xl border-2 border-white/10 bg-white/5 text-center peer-checked:border-orange-500 peer-checked:bg-orange-500/20 hover:bg-white/10 transition-all h-full">
                                <i class="fa-solid fa-spoon text-3xl text-gray-400 mb-3 group-hover:text-white peer-checked:text-orange-400"></i>
                                <h3 class="text-white font-bold mb-1">Rendah Garam</h3>
                                <p class="text-gray-400 text-xs">Hindari makanan tinggi natrium</p>
                            </div>
                            <div class="absolute top-3 right-3 hidden peer-checked:block text-orange-500">
                                <i class="fa-solid fa-circle-check text-xl"></i>
                            </div>
                        </label>
                    </div>

                    <!-- Peringatan SPK -->
                    <div class="mt-6 bg-orange-500/10 border border-orange-500/30 rounded-xl p-4 flex items-start gap-3">
                        <i class="fa-solid fa-wand-magic-sparkles text-orange-400 mt-1"></i>
                        <p class="text-sm text-orange-200">Algoritma SAW (Simple Additive Weighting) kami akan memproses preferensi Anda dalam hitungan milidetik untuk mencarikan kecocokan tertinggi dari seluruh katalog Sidoarjo Heritage.</p>
                    </div>

                    <div class="mt-8 flex justify-between">
                        <button type="button" onclick="prevStep(2)" class="bg-white/10 text-white font-bold py-3 px-6 rounded-xl hover:bg-white/20 transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-arrow-left"></i> Kembali
                        </button>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="bg-gradient-to-r from-orange-500 to-red-500 text-white font-bold py-3 px-8 rounded-xl hover:from-orange-600 hover:to-red-600 transition-all shadow-lg shadow-orange-500/30 flex items-center gap-2 group transform active:scale-95">
                            Hitung Rekomendasi 
                            <i class="fa-solid fa-bolt group-hover:animate-bounce"></i>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    function nextStep(step) {
        // Validasi Step Sebelumnya
        if(step === 2) {
            const portion = document.querySelector('input[name="portion"]:checked');
            if(!portion) {
                alert('Silakan pilih porsi terlebih dahulu!');
                return;
            }
        }
        if(step === 3) {
            const taste = document.querySelector('input[name="taste"]:checked');
            if(!taste) {
                alert('Silakan pilih tingkat rasa terlebih dahulu!');
                return;
            }
        }

        // Hide All
        document.querySelectorAll('.step-container').forEach(el => {
            el.classList.add('hidden', 'opacity-0', 'translate-x-8');
            el.classList.remove('block', 'opacity-100', 'translate-x-0');
        });

        // Show Current
        const currentStep = document.getElementById('step' + step);
        currentStep.classList.remove('hidden');
        
        // Timeout agar transisi CSS bekerja
        setTimeout(() => {
            currentStep.classList.remove('opacity-0', 'translate-x-8');
            currentStep.classList.add('opacity-100', 'translate-x-0');
        }, 50);

        // Update Progress Bar
        const bar = document.getElementById('progressBar');
        if(step === 1) bar.style.width = '33%';
        if(step === 2) bar.style.width = '66%';
        if(step === 3) bar.style.width = '100%';

        // Update Labels
        document.getElementById('stepLabel1').classList.remove('text-orange-400');
        document.getElementById('stepLabel2').classList.remove('text-orange-400');
        document.getElementById('stepLabel3').classList.remove('text-orange-400');
        document.getElementById('stepLabel' + step).classList.add('text-orange-400');
    }

    function prevStep(step) {
        // Hide All (dengan animasi geser ke kiri untuk "kembali")
        document.querySelectorAll('.step-container').forEach(el => {
            el.classList.add('hidden', 'opacity-0', '-translate-x-8');
            el.classList.remove('block', 'opacity-100', 'translate-x-0');
        });

        const currentStep = document.getElementById('step' + step);
        
        // Reset transform direction for the incoming step
        currentStep.classList.remove('translate-x-8');
        currentStep.classList.add('-translate-x-8');
        currentStep.classList.remove('hidden');
        
        setTimeout(() => {
            currentStep.classList.remove('opacity-0', '-translate-x-8');
            currentStep.classList.add('opacity-100', 'translate-x-0');
        }, 50);

        // Update Progress Bar
        const bar = document.getElementById('progressBar');
        if(step === 1) bar.style.width = '33%';
        if(step === 2) bar.style.width = '66%';

        // Update Labels
        document.getElementById('stepLabel1').classList.remove('text-orange-400');
        document.getElementById('stepLabel2').classList.remove('text-orange-400');
        document.getElementById('stepLabel3').classList.remove('text-orange-400');
        document.getElementById('stepLabel' + step).classList.add('text-orange-400');
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/spk/buyer/index.blade.php ENDPATH**/ ?>