@extends('layouts.app')

@section('title', 'Invoice #' . $order->order_code)

@section('content')
<div class="bg-gray-50 py-8 min-h-[calc(100vh-80px)]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Aksi Kembali & Cetak --}}
        <div class="flex justify-between items-center mb-6 print:hidden">
            <a href="{{ route('orders.history') }}"
                class="text-gray-600 hover:text-orange-600 font-medium flex items-center gap-2 transition-colors text-sm">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Riwayat
            </a>
            <button onclick="window.print()"
                class="bg-white border border-gray-200 text-gray-700 hover:text-orange-600 hover:border-orange-500 font-bold px-4 py-2 rounded-lg flex items-center gap-2 transition-colors text-sm shadow-sm">
                <i class="fa-solid fa-print"></i> Cetak Invoice
            </button>
        </div>

        {{-- Kanvas Invoice Digital --}}
        <div class="bg-white rounded-3xl shadow-md border border-gray-100 overflow-hidden relative" id="invoice-area">

            <div class="absolute top-0 right-0 w-56 h-56 bg-orange-500/5 rounded-bl-full z-0 pointer-events-none"></div>

            <div class="p-8 sm:p-10 relative z-10">

                {{-- Header Invoice --}}
                <div class="flex flex-col sm:flex-row justify-between items-start gap-6 border-b border-gray-100 pb-8 mb-8">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-8 h-8 bg-orange-600 text-white rounded-lg flex items-center justify-center font-black text-sm">S</div>
                            <span class="font-extrabold text-xl tracking-tight text-gray-900">Sidoarjo<span class="text-orange-600">Heritage</span></span>
                        </div>
                        <p class="text-xs text-gray-400">Jl. Pahlawan No 1 Sidoarjo<br>Jawa Timur, Indonesia</p>
                    </div>
                    <div class="text-left sm:text-right">
                        <h2 class="text-3xl font-black text-gray-200 uppercase tracking-widest mb-1">INVOICE</h2>
                        <p class="font-black text-gray-900 text-base">{{ $order->order_code }}</p>
                        <p class="text-xs text-gray-400 mt-1">Tanggal: {{ $order->created_at->format('d F Y') }}</p>

                        {{-- Badge Status --}}
                        @php
                            $badgeMap = [
                                'pending'    => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                'paid'       => 'bg-green-100 text-green-700 border-green-200',
                                'processing' => 'bg-blue-100 text-blue-700 border-blue-200',
                                'shipped'    => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                'completed'  => 'bg-gray-100 text-gray-700 border-gray-200',
                                'cancelled'  => 'bg-red-100 text-red-600 border-red-200',
                            ];
                            $labelMap = [
                                'pending'    => 'Menunggu Pembayaran',
                                'paid'       => 'Pembayaran Diterima',
                                'processing' => 'Sedang Diproses',
                                'shipped'    => 'Sedang Dikirim',
                                'completed'  => 'Selesai',
                                'cancelled'  => 'Dibatalkan',
                            ];
                            $badge = $badgeMap[$order->status] ?? 'bg-gray-100 text-gray-600 border-gray-200';
                            $label = $labelMap[$order->status] ?? $order->status;
                        @endphp
                        <div class="mt-3 inline-block text-xs font-bold px-3 py-1.5 rounded-full border {{ $badge }}">
                            {{ strtoupper($label) }}
                        </div>
                    </div>
                </div>

                {{-- Info Pelanggan & Pengiriman --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Ditagihkan Kepada:</h4>
                        <h3 class="font-bold text-gray-900">{{ $order->customer_name }}</h3>
                        <p class="text-sm text-gray-500 mt-0.5">{{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">
                            {{ $order->delivery_method === 'pickup' ? 'Metode Pengiriman:' : 'Dikirim Ke:' }}
                        </h4>
                        @if($order->delivery_method === 'pickup')
                        <p class="text-sm font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-store text-orange-500"></i> Ambil di Toko
                        </p>
                        @else
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $order->shipping_address }}</p>
                        @if($order->tracking_number)
                        <div class="bg-indigo-50 rounded-lg px-3 py-2 mt-2 border border-indigo-100 inline-flex items-center gap-2">
                            <i class="fa-solid fa-barcode text-indigo-500 text-xs"></i>
                            <span class="text-xs font-mono font-bold text-indigo-700">{{ $order->tracking_number }}</span>
                        </div>
                        @endif
                        @endif
                    </div>
                </div>

                {{-- Tabel Item Pesanan --}}
                <div class="overflow-x-auto mb-8">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-y border-gray-100">
                                <th class="py-3 px-4 font-bold text-gray-600 rounded-l-lg">Produk</th>
                                <th class="py-3 px-4 font-bold text-gray-600 text-center">Harga</th>
                                <th class="py-3 px-4 font-bold text-gray-600 text-center">Qty</th>
                                <th class="py-3 px-4 font-bold text-gray-600 text-right rounded-r-lg">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($order->items as $item)
                            <tr>
                                <td class="py-4 px-4">
                                    <span class="font-bold text-gray-900 block">{{ $item->product_name }}</span>
                                    
                                    {{-- Tombol Beri Ulasan (Hanya jika order selesai) --}}
                                    @if($order->status === 'completed')
                                        @php
                                            $hasReviewed = $order->testimonials->where('product_id', $item->product_id)->first();
                                        @endphp
                                        
                                        @if($hasReviewed)
                                            <span class="inline-flex items-center gap-1 text-[10px] text-green-600 font-bold mt-1 bg-green-50 px-2 py-0.5 rounded-full border border-green-100">
                                                <i class="fa-solid fa-check-circle"></i> Sudah Diulas
                                            </span>
                                        @else
                                            <button onclick="openReviewModal('{{ $item->product_id }}', '{{ e($item->product_name) }}')" 
                                                class="text-[10px] font-bold text-orange-600 hover:text-orange-700 mt-1 flex items-center gap-1 transition-colors underline decoration-dotted">
                                                <i class="fa-solid fa-star"></i> Beri Ulasan
                                            </button>
                                        @endif
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center text-gray-500">
                                    Rp{{ number_format($item->product_price, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 text-center font-bold text-gray-900">
                                    {{ $item->quantity }}
                                </td>
                                <td class="py-4 px-4 text-right font-bold text-gray-900">
                                    Rp{{ number_format($item->product_price * $item->quantity, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- MODAL ULASAN (Tersembunyi) --}}
                <div id="reviewModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-black/60 backdrop-blur-sm animate-fadeIn">
                    <div class="bg-white rounded-[2rem] w-full max-w-md overflow-hidden shadow-2xl animate-scaleUp">
                        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-orange-50/50">
                            <div>
                                <h3 class="font-black text-gray-900">Beri Ulasan Produk</h3>
                                <p id="modalProductName" class="text-xs text-orange-600 font-bold uppercase tracking-tight"></p>
                            </div>
                            <button onclick="closeReviewModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <i class="fa-solid fa-times text-xl"></i>
                            </button>
                        </div>
                        
                        <form action="{{ route('testimonials.store') }}" method="POST" class="p-6 space-y-5">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="product_id" id="modalProductId">
                            
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3 text-center">Beri Rating Anda</label>
                                <div class="flex justify-center gap-3">
                                    @for($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer group">
                                        <input type="radio" name="rating" value="{{ $i }}" class="sr-only peer" required {{ $i == 5 ? 'checked' : '' }}>
                                        <i class="fa-solid fa-star text-3xl text-gray-200 peer-checked:text-yellow-400 group-hover:text-yellow-300 transition-all duration-300"></i>
                                    </label>
                                    @endfor
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Ulasan Anda (Min 10 Karakter)</label>
                                <textarea name="review" rows="4" required minlength="10" maxlength="500"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all outline-none"
                                    placeholder="Ceritakan pengalaman Anda dengan produk ini..."></textarea>
                            </div>
                            
                            <button type="submit" class="w-full bg-gray-900 text-white font-black py-4 rounded-2xl hover:bg-black transition-all shadow-xl shadow-gray-900/20 active:scale-[0.98]">
                                KIRIM ULASAN
                            </button>
                        </form>
                    </div>
                </div>

                <script>
                    function openReviewModal(id, name) {
                        document.getElementById('modalProductId').value = id;
                        document.getElementById('modalProductName').innerText = name;
                        document.getElementById('reviewModal').classList.remove('hidden');
                        document.getElementById('reviewModal').classList.add('flex');
                        document.body.style.overflow = 'hidden';
                    }
                    function closeReviewModal() {
                        document.getElementById('reviewModal').classList.add('hidden');
                        document.getElementById('reviewModal').classList.remove('flex');
                        document.body.style.overflow = 'auto';
                    }
                </script>

                <div class="flex justify-end border-t border-gray-100 pt-6">
                    <div class="w-full sm:w-72 space-y-2 text-sm">
                        @php
                            $subtotal = $order->items->sum(fn($i) => $i->product_price * $i->quantity);
                            $shipping = $order->shipping_cost ?? 0;
                        @endphp
                        <div class="flex justify-between text-gray-500">
                            <span>Subtotal Produk</span>
                            <span class="font-bold text-gray-800">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if($shipping > 0)
                        <div class="flex justify-between text-gray-500">
                            <span>Ongkos Kirim</span>
                            <span class="font-bold text-gray-800">Rp{{ number_format($shipping, 0, ',', '.') }}</span>
                        </div>
                        @else
                        <div class="flex justify-between text-gray-500">
                            <span>Pengiriman</span>
                            <span class="font-bold text-green-600">Ambil di Toko (Gratis)</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center border-t border-gray-200 pt-3 mt-1">
                            <span class="font-black text-gray-900 uppercase text-sm">Total Pembayaran</span>
                            <span class="text-2xl font-black text-orange-600">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Catatan --}}
                @if($order->notes)
                <div class="mt-6 bg-gray-50 rounded-xl p-4 border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Catatan Pesanan</p>
                    <p class="text-sm text-gray-600">{{ $order->notes }}</p>
                </div>
                @endif

            </div>

            {{-- Footer Invoice --}}
            <div class="bg-orange-50 p-5 text-center border-t border-orange-100">
                <p class="text-sm font-bold text-orange-800">Terima Kasih Atas Kepercayaan Anda!</p>
                <p class="text-xs text-orange-500 mt-1">Pembelian Anda mendukung UMKM lokal Sidoarjo untuk terus berkarya.</p>
            </div>
        </div>

        {{-- Tombol Aksi Bawah --}}
        @if($order->status === 'pending')
        <div class="mt-6 text-center print:hidden">
            <a href="{{ route('payment.show', $order->id) }}"
                class="bg-orange-600 text-white font-bold px-8 py-3 rounded-xl hover:bg-orange-700 transition-colors shadow-md shadow-orange-600/20 inline-block">
                <i class="fa-solid fa-credit-card mr-2"></i> Lanjutkan Pembayaran
            </a>
        </div>
        @elseif($order->status === 'shipped' && $order->tracking_number)
        <div class="mt-6 text-center print:hidden">
            <a href="https://cekresi.com/?noresi={{ $order->tracking_number }}" target="_blank" rel="noopener"
                class="bg-indigo-600 text-white font-bold px-8 py-3 rounded-xl hover:bg-indigo-700 transition-colors inline-block">
                <i class="fa-solid fa-truck-fast mr-2"></i> Lacak Paket
            </a>
        </div>
        @endif

    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    #invoice-area, #invoice-area * { visibility: visible; }
    #invoice-area { position: absolute; left: 0; top: 0; width: 100%; }
}
</style>
@endsection
