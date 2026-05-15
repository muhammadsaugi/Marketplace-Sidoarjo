<?php $__env->startSection('title', 'Proses Pembayaran'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-[calc(100vh-80px)] bg-gray-50 flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-[2.5rem] shadow-2xl p-8 md:p-10 text-center border border-gray-100 relative overflow-hidden">
        
        
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-orange-500/5 rounded-full blur-2xl"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-orange-500/5 rounded-full blur-2xl"></div>

        <div class="relative">
            <div class="w-24 h-24 bg-orange-50 text-orange-600 rounded-3xl flex items-center justify-center mx-auto mb-8 rotate-12 animate-pulse">
                <i class="fa-solid fa-shield-halved text-4xl -rotate-12"></i>
            </div>
            
            <h2 class="text-3xl font-black text-gray-900 mb-3 tracking-tight">Mengamankan Pembayaran</h2>
            <p class="text-gray-500 text-sm leading-relaxed mb-10">Mohon tunggu sebentar, kami sedang menghubungkan Anda ke gerbang pembayaran aman Midtrans untuk memproses pesanan <strong>#<?php echo e($order->order_code); ?></strong>.</p>
            
            <div class="bg-gray-50 rounded-3xl p-6 mb-8 border border-gray-100">
                <div class="flex justify-between text-xs font-black text-gray-400 uppercase tracking-widest mb-3">
                    <span>Ringkasan Tagihan</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 font-medium">Total Pembayaran</span>
                    <span class="text-2xl font-black text-orange-600">Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></span>
                </div>
            </div>

            <button id="pay-button" class="w-full bg-gray-900 text-white font-black py-5 rounded-[1.5rem] hover:bg-black transition-all shadow-xl shadow-gray-900/20 active:scale-[0.98] flex items-center justify-center gap-3 group">
                <span>BAYAR SEKARANG</span>
                <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
            </button>
            
            <div class="mt-8 flex items-center justify-center gap-4 grayscale opacity-40">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/Midtrans.png" alt="Midtrans" class="h-4">
            </div>
            
            <p class="mt-8 text-[10px] text-gray-400 uppercase tracking-[0.2em] font-bold">100% Secure & Encrypted</p>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo e(config('services.midtrans.client_key')); ?>"></script>
<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    const snapToken = "<?php echo e($order->midtrans_token); ?>";
    
    console.log("Memulai Midtrans Snap dengan token:", snapToken);

    function triggerSnap() {
        if (!snapToken) {
            alert("Token pembayaran tidak ditemukan. Silakan refresh halaman.");
            return;
        }

        window.snap.pay(snapToken, {
            onSuccess: function(result) {
                /* Terpanggil saat pembayaran sukses (settlement) */
                window.location.href = "<?php echo e(route('orders.success', $order->id)); ?>";
            },
            onPending: function(result) {
                /* Terpanggil saat pembayaran tertunda (misal VA sudah digenerate tapi belum dibayar) */
                window.location.href = "<?php echo e(route('orders.detail', $order->id)); ?>";
            },
            onError: function(result) {
                /* Terpanggil saat terjadi kesalahan */
                alert("Terjadi kesalahan pada sistem pembayaran.");
                window.location.href = "<?php echo e(route('orders.detail', $order->id)); ?>";
            },
            onClose: function() {
                /* Terpanggil saat user menutup popup snap tanpa menyelesaikan pembayaran */
                // Tetap di sini atau biarkan user klik tombol bayar lagi
            }
        });
    }

    // Trigger otomatis saat halaman dimuat untuk UX yang lebih cepat
    window.addEventListener('DOMContentLoaded', (event) => {
        setTimeout(() => {
            triggerSnap();
        }, 500); // Beri sedikit jeda agar user bisa melihat animasi
    });

    payButton.onclick = function(e) {
        e.preventDefault();
        triggerSnap();
    };
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Web\oleh-oleh sidoarjo\resources\views/payment/show.blade.php ENDPATH**/ ?>