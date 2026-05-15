@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="bg-gray-50 py-8 min-h-[calc(100vh-80px)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <h1 class="text-3xl font-extrabold text-gray-900 mb-8">Keranjang Anda</h1>

        {{-- Notifikasi --}}
        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6 flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-green-500"></i> {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6 flex items-center gap-3">
            <i class="fa-solid fa-circle-exclamation text-red-500"></i> {{ session('error') }}
        </div>
        @endif

        @if(empty($cartItems))
        {{-- === KERANJANG KOSONG === --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-16 text-center">
            <i class="fa-solid fa-cart-shopping text-6xl text-gray-200 mb-6 block"></i>
            <h2 class="text-xl font-bold text-gray-700 mb-2">Keranjang Anda Kosong</h2>
            <p class="text-gray-400 text-sm mb-6">Yuk, temukan oleh-oleh khas Sidoarjo yang Anda sukai!</p>
            <a href="{{ route('products.index') }}" class="bg-orange-600 text-white font-bold px-8 py-3 rounded-xl hover:bg-orange-700 transition-colors">
                Mulai Belanja
            </a>
        </div>

        @else
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- ===================== DAFTAR ITEM ===================== --}}
            <div class="w-full lg:w-2/3">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                    {{-- Header (Desktop) --}}
                    <div class="hidden sm:grid grid-cols-12 gap-4 p-6 border-b border-gray-100 text-sm font-bold text-gray-500 uppercase tracking-wider">
                        <div class="col-span-6">Produk</div>
                        <div class="col-span-3 text-center">Kuantitas</div>
                        <div class="col-span-3 text-right">Total Harga</div>
                    </div>

                    @foreach($cartItems as $item)
                    @php $product = $item['product']; @endphp
                    <div class="p-5 border-b border-gray-50 flex flex-col sm:grid sm:grid-cols-12 gap-4 sm:items-center hover:bg-orange-50/20 transition-colors relative group">

                        {{-- Hapus (Mobile) --}}
                        <form action="{{ route('cart.destroy', $product->id) }}" method="POST" class="absolute top-4 right-4 sm:hidden">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>

                        {{-- Info Produk --}}
                        <div class="col-span-6 flex items-start sm:items-center gap-4">
                            <div class="w-20 h-20 shrink-0 rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                                @php
                                    $imageUrl = $product->image;
                                    if ($imageUrl && !Str::startsWith($imageUrl, ['http://', 'https://'])) {
                                        $imageUrl = Storage::url($imageUrl);
                                    }
                                @endphp
                                <img src="{{ $imageUrl ?? 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1' }}"
                                    alt="{{ e($product->name) }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-orange-600 bg-orange-100 px-2 py-0.5 rounded uppercase">
                                    {{ $product->category->name ?? 'Produk' }}
                                </span>
                                <h3 class="font-bold text-gray-900 mt-1 line-clamp-2 text-sm sm:text-base">{{ $product->name }}</h3>
                                <p class="text-gray-500 text-sm mt-0.5">Rp{{ number_format($product->price, 0, ',', '.') }}/pcs</p>
                            </div>
                        </div>

                        {{-- Update Kuantitas via Form PATCH --}}
                        <div class="col-span-3 flex justify-start sm:justify-center mt-2 sm:mt-0">
                            <form action="{{ route('cart.update', $product->id) }}" method="POST" class="flex items-center">
                                @csrf @method('PATCH')
                                <div class="flex items-center border border-gray-300 rounded-lg bg-white overflow-hidden shadow-sm">
                                    <button type="submit" name="quantity" value="{{ max(1, $item['qty'] - 1) }}"
                                        class="px-3 py-2 text-gray-600 hover:bg-gray-100 transition-colors">
                                        <i class="fa-solid fa-minus text-xs"></i>
                                    </button>
                                    <span class="w-10 text-center text-sm font-bold text-gray-900">{{ $item['qty'] }}</span>
                                    <button type="submit" name="quantity" value="{{ $item['qty'] + 1 }}"
                                        class="px-3 py-2 text-gray-600 hover:bg-gray-100 transition-colors">
                                        <i class="fa-solid fa-plus text-xs"></i>
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Total & Hapus (Desktop) --}}
                        <div class="col-span-3 flex items-center justify-between sm:justify-end mt-2 sm:mt-0">
                            <span class="sm:hidden text-sm text-gray-500">Total:</span>
                            <div class="flex items-center gap-3">
                                <span class="font-extrabold text-gray-900 text-base sm:text-lg">
                                    Rp{{ number_format($item['line_total'], 0, ',', '.') }}
                                </span>
                                <form action="{{ route('cart.destroy', $product->id) }}" method="POST" class="hidden sm:block">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="text-gray-300 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 opacity-0 group-hover:opacity-100 transition-all">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    {{-- Footer Keranjang --}}
                    <div class="p-4 sm:p-6 bg-gray-50 flex items-center justify-between border-t border-gray-100">
                        <a href="{{ route('products.index') }}" class="text-sm font-bold text-orange-600 hover:text-orange-700 flex items-center gap-2">
                            <i class="fa-solid fa-arrow-left"></i> Lanjut Belanja
                        </a>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm text-red-500 hover:text-red-600 font-medium">
                                Kosongkan Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ===================== RINGKASAN BELANJA ===================== --}}
            <div class="w-full lg:w-1/3">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 sticky top-28">
                    <h2 class="text-lg font-bold text-gray-900 mb-6">Ringkasan Belanja</h2>

                    <div class="space-y-4 text-sm text-gray-600 mb-6">
                        <div class="flex justify-between">
                            <span>Total Harga ({{ count($cartItems) }} Barang)</span>
                            {{-- Harga SELALU dari server, tidak bisa dimanipulasi --}}
                            <span class="font-medium text-gray-900">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Diskon / Promo</span>
                            <span class="font-medium text-green-600">- Rp0</span>
                        </div>
                    </div>

                    <hr class="border-dashed border-gray-200 mb-6">

                    <div class="flex justify-between items-center mb-8">
                        <span class="font-bold text-gray-900">Total Tagihan</span>
                        <div class="text-right">
                            <span class="block text-2xl font-black text-orange-600 tracking-tight">
                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                            <span class="text-xs text-gray-400 italic">Belum termasuk ongkir</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                        class="w-full bg-orange-600 text-white font-bold text-base py-4 rounded-xl hover:bg-orange-700 focus:ring-4 focus:ring-orange-200 transition-all shadow-lg shadow-orange-600/30 flex items-center justify-center gap-2">
                        Lanjut ke Pembayaran <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    {{-- Trust Badges --}}
                    <div class="mt-6 flex flex-col items-center">
                        <div class="flex gap-3 text-gray-300">
                            <i class="fa-brands fa-cc-visa text-3xl"></i>
                            <i class="fa-brands fa-cc-mastercard text-3xl"></i>
                            <div class="h-8 border-r border-gray-200 mx-1"></div>
                            <i class="fa-solid fa-money-bill-transfer text-3xl"></i>
                        </div>
                        <span class="text-xs text-gray-400 mt-3 font-medium flex items-center gap-1">
                            <i class="fa-solid fa-lock text-green-500"></i> Pembayaran Aman Terenkripsi
                        </span>
                    </div>
                </div>
            </div>

        </div>
        @endif

    </div>
</div>
@endsection
