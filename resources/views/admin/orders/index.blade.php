@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('header', 'Daftar Pesanan Masuk')

@section('content')
<div class="space-y-4">

    {{-- Notifikasi --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-circle-check text-green-500"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-circle-exclamation text-red-500"></i> {{ session('error') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Top Bar Filter (form GET yang terhubung ke Controller) --}}
        <form action="{{ route('admin.orders.index') }}" method="GET"
              class="p-5 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gray-50/50">

            <div class="flex items-center gap-3 flex-wrap">
                {{-- Filter Status --}}
                <select name="status" onchange="this.form.submit()"
                    class="bg-white border border-gray-200 rounded-lg text-sm py-2 px-3 text-gray-600 focus:ring-orange-500 shadow-sm">
                    <option value="">Semua Status</option>
                    @foreach(['pending'=>'Baru','paid'=>'Dibayar','processing'=>'Diproses','shipped'=>'Dikirim','completed'=>'Selesai','cancelled'=>'Dibatalkan'] as $val => $label)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>

                @if(request()->anyFilled(['status', 'search']))
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-red-500 hover:text-red-600 font-medium flex items-center gap-1">
                    <i class="fa-solid fa-xmark"></i> Reset
                </a>
                @endif
            </div>

            {{-- Pencarian --}}
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari No. Invoice / Nama..."
                    class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 w-full md:w-64 bg-white shadow-sm">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white text-gray-400 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-bold">Detail Pesanan</th>
                        <th class="px-6 py-4 font-bold">Tanggal</th>
                        <th class="px-6 py-4 font-bold text-right">Total</th>
                        <th class="px-6 py-4 font-bold text-center">Status</th>
                        <th class="px-6 py-4 font-bold text-center">Ubah Status & Resi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-50">

                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50/50 transition-colors">

                        {{-- Info Pesanan --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center font-bold text-sm shrink-0">
                                    {{ strtoupper(substr($order->user->name ?? 'U', 0, 2)) }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-sm">{{ $order->order_code }}</h4>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        <i class="fa-regular fa-user mr-1"></i>{{ $order->customer_name }}
                                        @if($order->delivery_method === 'delivery')
                                        <span class="ml-2 text-blue-500"><i class="fa-solid fa-truck-fast"></i> Kirim</span>
                                        @else
                                        <span class="ml-2 text-green-500"><i class="fa-solid fa-store"></i> Ambil</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </td>

                        {{-- Tanggal --}}
                        <td class="px-6 py-4 text-gray-500 text-xs whitespace-nowrap">
                            {{ $order->created_at->format('d M Y') }}<br>
                            <span class="text-gray-400">{{ $order->created_at->format('H:i') }}</span>
                        </td>

                        {{-- Total — field yang benar: total_amount --}}
                        <td class="px-6 py-4 font-bold text-gray-900 text-right whitespace-nowrap">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>

                        {{-- Badge Status --}}
                        <td class="px-6 py-4 text-center">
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
                                    'pending'    => 'Pending',
                                    'paid'       => 'Dibayar',
                                    'processing' => 'Diproses',
                                    'shipped'    => 'Dikirim',
                                    'completed'  => 'Selesai',
                                    'cancelled'  => 'Dibatalkan',
                                ];
                                $badge = $badgeMap[$order->status] ?? 'bg-gray-100 text-gray-600 border-gray-200';
                                $label = $labelMap[$order->status] ?? $order->status;
                            @endphp
                            <span class="text-xs font-bold px-3 py-1 rounded border {{ $badge }}">{{ $label }}</span>

                            {{-- Tampilkan resi jika sudah ada --}}
                            @if($order->tracking_number)
                            <p class="text-[10px] text-indigo-600 font-mono mt-1">
                                <i class="fa-solid fa-barcode"></i> {{ $order->tracking_number }}
                            </p>
                            @endif
                        </td>

                        {{-- Form Update Status & Resi --}}
                        <td class="px-6 py-4">
                            @php
                                // Tampilkan form hanya jika masih bisa diubah
                                $validTransitions = [
                                    'pending'    => ['processing', 'cancelled'],
                                    'processing' => ['shipped', 'cancelled'],
                                    'shipped'    => ['completed'],
                                    'paid'       => ['processing', 'cancelled'],
                                    'completed'  => [],
                                    'cancelled'  => [],
                                ];
                                $options = $validTransitions[$order->status] ?? [];
                            @endphp

                            @if(!empty($options))
                            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="flex flex-col gap-2">
                                @csrf
                                @method('PATCH')

                                <div class="flex items-center gap-2">
                                    <select name="status"
                                        class="text-xs border-gray-200 rounded-lg py-1.5 pl-2 pr-6 focus:ring-orange-500 text-gray-700 bg-white flex-1">
                                        <option value="{{ $order->status }}" disabled selected>{{ $label }}</option>
                                        @foreach($options as $opt)
                                        <option value="{{ $opt }}">
                                            {{ $labelMap[$opt] ?? $opt }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <button type="submit"
                                        class="bg-gray-900 text-white w-7 h-7 rounded-lg hover:bg-black flex items-center justify-center transition-colors shrink-0"
                                        title="Simpan">
                                        <i class="fa-solid fa-check text-xs"></i>
                                    </button>
                                </div>

                                {{-- Input Resi & Driver — muncul saat status bisa ke shipped --}}
                                @if(in_array('shipped', $options) || $order->status === 'shipped')
                                <input type="text" name="tracking_number"
                                    value="{{ $order->tracking_number }}"
                                    placeholder="No. Resi Kurir (Opsional)"
                                    maxlength="100"
                                    class="text-xs w-full border-gray-200 rounded-lg py-1.5 px-3 mb-2 focus:ring-orange-500 focus:border-orange-500 placeholder-gray-300 bg-orange-50/50">
                                
                                @if($order->delivery_method === 'delivery')
                                <select name="driver_id" class="text-xs w-full border-gray-200 rounded-lg py-1.5 px-3 focus:ring-orange-500 bg-orange-50/50">
                                    <option value="">Pilih Driver (Wajib)</option>
                                    @foreach($drivers as $driver)
                                        <option value="{{ $driver->id }}" {{ $order->driver_id == $driver->id ? 'selected' : '' }}>{{ $driver->name }}</option>
                                    @endforeach
                                </select>
                                @endif
                                @endif
                            </form>
                            @else
                            <span class="text-xs text-gray-400 italic">Tidak dapat diubah</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-gray-400">
                            <i class="fa-solid fa-inbox text-4xl mb-3 block"></i>
                            <p class="font-medium">Belum ada pesanan masuk</p>
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Paginasi --}}
        @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $orders->links() }}
        </div>
        @endif

    </div>
</div>
@endsection
