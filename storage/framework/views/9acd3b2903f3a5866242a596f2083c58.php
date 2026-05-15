<?php $__env->startSection('title', 'Detail Pesanan Driver'); ?>

<?php $__env->startSection('content'); ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center gap-4 mb-8">
        <a href="<?php echo e(route('driver.dashboard')); ?>" class="text-gray-500 hover:text-orange-600 transition-colors">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Pesanan #<?php echo e($order->order_code); ?></h1>
    </div>

    <?php if($errors->any()): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
            <ul class="list-disc pl-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Pengiriman</h2>
        <div class="space-y-3 text-sm text-gray-700">
            <p><strong>Penerima:</strong> <?php echo e($order->customer_name); ?></p>
            <p><strong>Telepon:</strong> <?php echo e($order->customer_phone); ?></p>
            <p><strong>Alamat:</strong> <?php echo e($order->delivery_address); ?>, <?php echo e($order->delivery_city); ?></p>
            <p><strong>Catatan:</strong> <?php echo e($order->notes ?: '-'); ?></p>
        </div>
    </div>

    <?php if($order->status === 'shipped'): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Update Lokasi Pengantaran</h2>
        <p class="text-sm text-gray-600 mb-4">Gunakan fitur cari atau geser marker untuk mengupdate posisi Anda saat ini.</p>
        
        <div class="mb-4 relative">
            <div class="flex gap-2">
                <input type="text" id="address-search" placeholder="Cari alamat atau lokasi..." 
                       class="flex-1 border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                <button type="button" id="btn-search" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-xl hover:bg-gray-200 transition-colors">
                    <i class="fa-solid fa-search"></i>
                </button>
            </div>
            <div id="search-results" class="absolute z-[1000] w-full bg-white border border-gray-200 rounded-xl shadow-lg mt-1 hidden"></div>
        </div>

        <div id="map" class="w-full rounded-xl mb-4 z-0 border border-gray-200" style="height: 400px; min-height: 400px;"></div>
        
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div id="location-status" class="text-sm text-gray-500 flex items-center gap-2">
                <i class="fa-solid fa-location-dot"></i>
                <span>Menunggu update...</span>
            </div>
            <button type="button" id="btn-update-location" class="w-full sm:w-auto bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200">
                <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Update Lokasi Saya
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 text-xl">
                <i class="fa-solid fa-box-check"></i>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Konfirmasi Selesai Kirim</h2>
        </div>
        
        <form action="<?php echo e(route('driver.complete', $order->id)); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
            <?php echo csrf_field(); ?>
            <div class="relative group">
                <div class="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-orange-400 transition-colors cursor-pointer" id="drop-zone">
                    <i class="fa-solid fa-camera text-4xl text-gray-300 group-hover:text-orange-400 transition-colors mb-2"></i>
                    <p class="text-gray-500 font-medium" id="file-label">Klik untuk upload foto bukti pengiriman</p>
                    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG (Max 2MB)</p>
                    <input type="file" name="photo" id="photo-input" accept="image/*" required class="absolute inset-0 opacity-0 cursor-pointer">
                </div>
                <div id="preview-container" class="mt-4 hidden">
                    <img id="photo-preview" src="#" alt="Preview" class="rounded-xl w-full max-h-64 object-cover border border-gray-100">
                </div>
            </div>
            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-2xl transition-all shadow-lg shadow-green-100 text-lg">
                <i class="fa-solid fa-circle-check mr-2"></i> Tandai Selesai Dikirim
            </button>
        </form>
    </div>
    <?php else: ?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-green-50 p-8 text-center border-b border-gray-100">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                <i class="fa-solid fa-check-circle text-5xl text-green-500"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Status: Selesai Dikirim</h2>
            <p class="text-gray-500 mt-2">Pengiriman telah berhasil diselesaikan oleh Anda.</p>
        </div>
        
        <?php if($order->delivery_photo): ?>
        <div class="p-6">
            <p class="text-sm font-bold text-gray-900 mb-4">Bukti Pengiriman:</p>
            <img src="<?php echo e(asset('storage/' . $order->delivery_photo)); ?>" alt="Bukti" class="rounded-2xl w-full max-w-md mx-auto object-cover shadow-lg">
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- MAP LOGIC ---
        if (document.getElementById('map')) {
            let lat = <?php echo e($order->delivery_lat ?? '-7.4478'); ?>;
            let lng = <?php echo e($order->delivery_lng ?? '112.7183'); ?>;

            const map = L.map('map').setView([lat, lng], 15);
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; CARTO'
            }).addTo(map);

            const marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            
            function updateStatus(lat, lng) {
                document.getElementById('location-status').innerHTML = `<i class="fa-solid fa-location-dot text-indigo-500"></i> Posisi: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
            }
            
            updateStatus(lat, lng);

            marker.on('dragend', function(e) {
                lat = marker.getLatLng().lat;
                lng = marker.getLatLng().lng;
                updateStatus(lat, lng);
            });

            // --- SEARCH LOGIC ---
            const searchInput = document.getElementById('address-search');
            const searchBtn = document.getElementById('btn-search');
            const searchResults = document.getElementById('search-results');

            async function performSearch() {
                const query = searchInput.value;
                if (query.length < 3) return;

                searchBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
                
                try {
                    const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=5`);
                    const data = await response.json();
                    
                    searchResults.innerHTML = '';
                    if (data.length > 0) {
                        searchResults.classList.remove('hidden');
                        data.forEach(item => {
                            const div = document.createElement('div');
                            div.className = 'px-4 py-3 hover:bg-gray-50 cursor-pointer text-sm border-b border-gray-100 last:border-0';
                            div.innerText = item.display_name;
                            div.onclick = () => {
                                lat = parseFloat(item.lat);
                                lng = parseFloat(item.lon);
                                marker.setLatLng([lat, lng]);
                                map.setView([lat, lng], 16);
                                updateStatus(lat, lng);
                                searchResults.classList.add('hidden');
                                searchInput.value = item.display_name;
                            };
                            searchResults.appendChild(div);
                        });
                    } else {
                        searchResults.classList.add('hidden');
                    }
                } catch (err) {
                    console.error('Search error:', err);
                } finally {
                    searchBtn.innerHTML = '<i class="fa-solid fa-search"></i>';
                }
            }

            searchBtn.onclick = performSearch;
            searchInput.onkeyup = (e) => { if (e.key === 'Enter') performSearch(); };
            
            // Close search results on click outside
            document.onclick = (e) => {
                if (!searchResults.contains(e.target) && e.target !== searchInput) {
                    searchResults.classList.add('hidden');
                }
            };

            // --- UPDATE LOCATION BTN ---
            document.getElementById('btn-update-location').addEventListener('click', function() {
                const btn = this;
                const originalContent = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Mengirim...';
                btn.disabled = true;

                fetch('<?php echo e(route("driver.update_location", $order->id)); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({ lat: lat, lng: lng })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('location-status').innerHTML = '<span class="text-green-600 font-bold"><i class="fa-solid fa-check-double"></i> Lokasi Berhasil Terkirim ke Pelanggan!</span>';
                        btn.classList.replace('bg-indigo-600', 'bg-green-600');
                        setTimeout(() => {
                            btn.classList.replace('bg-green-600', 'bg-indigo-600');
                        }, 2000);
                    }
                })
                .catch(err => alert('Gagal update lokasi'))
                .finally(() => {
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                });
            });
        }

        // --- FILE PREVIEW LOGIC ---
        const photoInput = document.getElementById('photo-input');
        if (photoInput) {
            photoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    document.getElementById('file-label').innerText = file.name;
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('photo-preview').src = e.target.result;
                        document.getElementById('preview-container').classList.remove('hidden');
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.driver', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/driver/show.blade.php ENDPATH**/ ?>