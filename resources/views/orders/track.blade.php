<!-- resources/views/orders/track.blade.php -->
@extends('layouts.app')

@section('title', 'Lacak Pesanan')

@section('content')
{{-- Leaflet Assets (Using Cloudflare for maximum reliability) --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>

<style>
    .leaflet-tooltip-custom {
        background: rgba(0, 0, 0, 0.85);
        border: none;
        color: white;
        font-weight: 800;
        border-radius: 12px;
        padding: 6px 12px;
        font-size: 11px;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.3);
    }
    .leaflet-tooltip-left:before, .leaflet-tooltip-right:before { display: none; }
    .timeline-item { position: relative; }
    .timeline-line {
        position: absolute;
        left: 24px;
        top: 48px;
        bottom: -40px;
        width: 2px;
        background: #f3f4f6;
    }
    .timeline-item:last-child .timeline-line { display: none; }
    
    /* Animation for the live dot */
    @keyframes pulse-green {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }
    .pulse-dot { animation: pulse-green 2s infinite; }
</style>

<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6">
    
    <div class="mb-12 text-center">
        <h1 class="text-4xl font-black text-gray-900 mb-6 tracking-tight">Lacak Pesanan</h1>
        <form action="{{ route('orders.track') }}" method="GET" class="flex gap-3 max-w-lg mx-auto bg-white p-2 rounded-[2rem] shadow-xl border border-gray-100">
            <input type="text" name="order_code" value="{{ request('order_code') }}" placeholder="Kode Pesanan (ORD-XXXX)" required
                   class="flex-1 bg-transparent border-none focus:ring-0 px-6 py-3 font-bold text-gray-700 outline-none">
            <button type="submit" class="bg-gray-900 text-white px-8 py-3 rounded-2xl font-black hover:bg-orange-600 transition-all shadow-lg">
                Cari
            </button>
        </form>
    </div>

    @if($order)
        <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-gray-100 mb-16">
            {{-- Header --}}
            <div class="bg-gradient-to-br from-gray-900 to-gray-800 p-10 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/10 rounded-full -mr-32 -mt-32 blur-3xl"></div>
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8 relative z-10">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <span class="bg-orange-500 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest text-white shadow-lg shadow-orange-500/30">Live Tracking</span>
                            <span class="text-gray-400 text-xs font-bold font-mono">#{{ $order->order_code }}</span>
                        </div>
                        <h2 class="text-3xl md:text-5xl font-black leading-tight tracking-tighter">
                            @if($order->status === 'completed') Paket Telah Diterima
                            @elseif($order->status === 'shipped') Sedang Dikirim
                            @elseif($order->status === 'processing') Sedang Disiapkan
                            @else {{ ucfirst($order->status) }} @endif
                        </h2>
                    </div>
                    <div class="bg-white/10 backdrop-blur-2xl px-8 py-6 rounded-[2rem] border border-white/20 shadow-2xl text-center min-w-[200px]">
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-2">Estimasi Tiba</p>
                        <p class="text-3xl font-black text-orange-500">Hari Ini</p>
                    </div>
                </div>
            </div>

            {{-- Map --}}
            @if(in_array($order->status, ['shipped', 'completed']) && $order->delivery_method === 'delivery')
            <div class="w-full bg-gray-100 border-b border-gray-200 relative">
                <div id="tracking-map" style="height: 450px; width: 100%;" class="z-0"></div>
                <div class="absolute top-6 left-6 z-[1000] pointer-events-none">
                    <div class="bg-white px-4 py-2 rounded-xl shadow-2xl border border-gray-100 flex items-center gap-3">
                        <div class="w-3 h-3 bg-green-500 rounded-full pulse-dot"></div>
                        <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest">Sidoarjo Heritage Logistics</span>
                    </div>
                </div>
            </div>
            @endif

            <div class="p-8 lg:p-14">
                <div class="flex flex-col lg:flex-row gap-16">
                    {{-- Info --}}
                    <div class="w-full lg:w-1/3 space-y-10">
                        <div class="p-8 bg-gray-50 rounded-[2rem] border border-gray-100">
                            <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-8">Informasi Kurir</h3>
                            <div class="flex items-center gap-5">
                                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-gray-900 text-3xl shadow-sm border border-gray-100">
                                    <i class="fa-solid fa-user-ninja"></i>
                                </div>
                                <div>
                                    <p class="font-black text-gray-900 text-xl leading-none mb-2">{{ $order->driver ? $order->driver->name : 'Kurir Toko' }}</p>
                                    <p class="text-xs text-orange-600 font-bold uppercase tracking-wider">Verified Driver</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-8 bg-gray-50 rounded-[2rem] border border-gray-100">
                            <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-8">Alamat Tujuan</h3>
                            <div class="flex gap-5">
                                <div class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center text-orange-600 shrink-0 shadow-inner">
                                    <i class="fa-solid fa-location-crosshairs"></i>
                                </div>
                                <div>
                                    <p class="font-black text-gray-900 text-lg mb-2">{{ $order->customer_name }}</p>
                                    <p class="text-sm text-gray-500 leading-relaxed font-bold">{{ $order->delivery_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Timeline --}}
                    <div class="w-full lg:w-2/3">
                        <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-10 ml-2">Riwayat Perjalanan</h3>
                        
                        <div class="space-y-12">
                            @forelse($order->trackings as $index => $track)
                            <div class="timeline-item flex gap-8">
                                <div class="timeline-line"></div>
                                {{-- Icon Container --}}
                                <div class="w-12 h-12 shrink-0 rounded-2xl flex items-center justify-center z-10 
                                     {{ $index === 0 ? 'bg-orange-500 text-white shadow-xl shadow-orange-500/30 scale-110' : 'bg-white text-gray-400 border-2 border-gray-100' }}">
                                    <i class="fa-solid {{ $track->status === 'completed' ? 'fa-check-double' : ($track->status === 'shipped' ? 'fa-truck-fast' : 'fa-clock') }} text-sm"></i>
                                </div>
                                
                                {{-- Content Card --}}
                                <div class="flex-1 bg-white p-8 rounded-[2rem] border border-gray-100 shadow-sm transition-all hover:shadow-xl hover:-translate-y-1">
                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 mb-4">
                                        <h4 class="font-black text-gray-900 text-2xl tracking-tight leading-none">
                                            @php
                                                $statusLabel = match($track->status) {
                                                    'shipped' => 'Dalam Perjalanan',
                                                    'completed' => 'Paket Diterima',
                                                    'processing' => 'Diproses Admin',
                                                    'paid' => 'Pembayaran Berhasil',
                                                    default => ucfirst($track->status)
                                                };
                                            @endphp
                                            {{ $statusLabel }}
                                        </h4>
                                        <span class="text-[10px] text-gray-400 font-black bg-gray-50 px-4 py-2 rounded-xl border border-gray-100 uppercase tracking-widest shrink-0">
                                            {{ $track->created_at->format('d M Y, H:i') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-500 text-base font-bold leading-relaxed mb-6">{{ $track->description }}</p>
                                    
                                    @if($track->photo)
                                    <div class="group relative inline-block overflow-hidden rounded-[2rem] border-4 border-gray-50 shadow-lg">
                                        <a href="{{ asset('storage/' . $track->photo) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $track->photo) }}" alt="Bukti" class="w-full max-w-sm h-48 object-cover transition-transform duration-500 group-hover:scale-110">
                                            <div class="absolute inset-0 bg-gray-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                <div class="bg-white/20 backdrop-blur-md p-4 rounded-full text-white border border-white/40"><i class="fa-solid fa-expand text-2xl"></i></div>
                                            </div>
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <p class="text-gray-400 font-bold italic p-8 text-center bg-gray-50 rounded-[2rem]">Belum ada riwayat pelacakan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif(request()->filled('order_code'))
        <div class="bg-white rounded-[3rem] shadow-2xl p-20 text-center border border-gray-100">
            <div class="w-32 h-32 bg-red-50 rounded-[3rem] flex items-center justify-center mx-auto mb-10 shadow-inner">
                <i class="fa-solid fa-search-minus text-6xl text-red-300 opacity-60"></i>
            </div>
            <h3 class="text-4xl font-black text-gray-900 tracking-tighter mb-4">Pesanan Tidak Ada</h3>
            <p class="text-gray-500 max-w-md mx-auto font-bold text-lg leading-relaxed">Kode <b>"{{ request('order_code') }}"</b> tidak ditemukan. Cek e-mail atau riwayat pesanan Anda.</p>
            <div class="mt-12 flex justify-center gap-6">
                <a href="{{ route('orders.track') }}" class="bg-gray-900 text-white px-12 py-5 rounded-3xl font-black hover:bg-orange-600 transition-all shadow-2xl shadow-gray-200">Coba Lagi</a>
            </div>
        </div>
    @endif
</div>

@if($order && in_array($order->status, ['shipped', 'completed']) && $order->delivery_method === 'delivery')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof L === 'undefined') {
            console.error('Leaflet failed to load.');
            return;
        }

        setTimeout(() => {
            const mapContainer = document.getElementById('tracking-map');
            if (!mapContainer) return;

            const storeLat = -7.4478; 
            const storeLng = 112.7183;
            const courierLat = {{ $order->delivery_lat ?? '-7.4500' }};
            const courierLng = {{ $order->delivery_lng ?? '112.7200' }};
            
            const map = L.map('tracking-map', { zoomControl: false, attributionControl: false }).setView([courierLat, courierLng], 15);
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png').addTo(map);

            const storeIcon = L.divIcon({
                html: '<div class="w-10 h-10 bg-gray-900 rounded-full flex items-center justify-center shadow-2xl border-4 border-white text-white"><i class="fa-solid fa-shop text-sm"></i></div>',
                className: '', iconSize: [40, 40], iconAnchor: [20, 20]
            });

            const courierIcon = L.divIcon({
                html: '<div class="w-14 h-14 bg-white rounded-[1rem] flex items-center justify-center shadow-2xl border-2 border-orange-500 text-orange-600"><i class="fa-solid fa-truck-fast text-xl"></i></div>',
                className: '', iconSize: [56, 56], iconAnchor: [28, 28]
            });

            L.marker([storeLat, storeLng], {icon: storeIcon}).addTo(map)
                .bindTooltip("Outlet Sidoarjo Heritage", { permanent: true, direction: 'top', className: 'leaflet-tooltip-custom', offset: [0, -15] });
            
            const courierMarker = L.marker([courierLat, courierLng], {icon: courierIcon}).addTo(map)
                .bindTooltip("Lokasi Paket Anda", { permanent: true, direction: 'top', className: 'leaflet-tooltip-custom', offset: [0, -20] });

            const path = [[storeLat, storeLng], [courierLat, courierLng]];
            const polyline = L.polyline(path, { color: '#f97316', weight: 8, opacity: 0.2, lineJoin: 'round' }).addTo(map);
            L.polyline(path, { color: '#f97316', weight: 3, opacity: 0.8, dashArray: '8, 12', lineJoin: 'round' }).addTo(map);

            map.fitBounds(polyline.getBounds(), {padding: [100, 100]});
            setTimeout(() => { map.invalidateSize(); }, 800);
        }, 500);
    });
</script>
@endif
@endsection
