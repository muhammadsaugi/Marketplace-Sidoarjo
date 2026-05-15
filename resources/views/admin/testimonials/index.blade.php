@extends('layouts.admin')

@section('title', 'Moderasi Ulasan Pelanggan')
@section('header', 'Moderasi Ulasan')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h3 class="text-lg font-bold text-gray-900">Daftar Testimoni</h3>
            <p class="text-sm text-gray-500">Kelola ulasan yang muncul di landing page utama.</p>
        </div>
        <div class="flex gap-2">
            <form action="{{ route('admin.testimonials.sync') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-1.5 bg-orange-600 text-white text-xs font-black rounded-xl hover:bg-orange-700 transition-all flex items-center gap-2 shadow-lg shadow-orange-600/20">
                    <i class="fa-solid fa-sync-alt"></i>
                    SINKRONKAN RATING
                </button>
            </form>
            <span class="px-4 py-1.5 bg-blue-50 text-blue-600 text-xs font-bold rounded-xl border border-blue-100 flex items-center">
                Total: {{ $testimonials->count() }}
            </span>
        </div>
    </div>

    @if(session('success'))
    <div class="m-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3 animate-fadeIn">
        <i class="fa-solid fa-circle-check text-green-500"></i>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold">Pelanggan & Produk</th>
                    <th class="px-6 py-4 font-bold text-center">Rating</th>
                    <th class="px-6 py-4 font-bold">Ulasan</th>
                    <th class="px-6 py-4 font-bold text-center">Status</th>
                    <th class="px-6 py-4 font-bold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($testimonials as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="font-bold text-gray-900">{{ $item->customer_name }}</span>
                            <span class="text-xs text-gray-400">Order: #{{ $item->order->order_code ?? $item->order_id }}</span>
                            <span class="text-[11px] text-orange-600 font-medium mt-1">
                                <i class="fa-solid fa-box mr-1"></i> {{ $item->product->name ?? 'Produk Dihapus' }}
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-0.5">
                            @for($i=1; $i<=5; $i++)
                                <i class="fa-solid fa-star text-[10px] {{ $i <= $item->rating ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                            @endfor
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm text-gray-600 max-w-xs truncate" title="{{ $item->review }}">
                            {{ $item->review }}
                        </p>
                        <span class="text-[10px] text-gray-400 block mt-1">{{ $item->created_at->format('d M Y, H:i') }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($item->is_approved)
                            <span class="px-2.5 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full border border-green-200">
                                <i class="fa-solid fa-circle-check mr-1"></i> PUBLISH
                            </span>
                        @else
                            <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 text-[10px] font-bold rounded-full border border-yellow-200">
                                <i class="fa-solid fa-clock mr-1"></i> PENDING
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('admin.testimonials.toggle', $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all
                                {{ $item->is_approved 
                                    ? 'bg-red-50 text-red-600 hover:bg-red-100' 
                                    : 'bg-green-50 text-green-600 hover:bg-green-100' }}">
                                <i class="fa-solid {{ $item->is_approved ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                {{ $item->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <i class="fa-solid fa-comment-slash text-4xl text-gray-200 mb-3"></i>
                            <p class="text-gray-400 text-sm font-medium">Belum ada ulasan dari pelanggan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
