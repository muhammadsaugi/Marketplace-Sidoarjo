@extends('layouts.admin')

@section('title', 'Pengaturan Toko')
@section('header', 'Pengaturan Sistem')

@section('content')
<div class="max-w-5xl">
    {{-- Notifikasi --}}
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl flex items-center gap-3 animate-fadeIn">
        <i class="fa-solid fa-circle-check text-green-500"></i>
        <span class="text-sm font-bold">{{ session('success') }}</span>
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
        @csrf

        {{-- Section 1: Identitas Toko --}}
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-gray-50 bg-gray-50/50">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center text-xl shadow-sm">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-gray-900 uppercase tracking-tight">Identitas Utama</h3>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-0.5">Branding & Deskripsi Bisnis</p>
                    </div>
                </div>
            </div>
            
            <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-1">
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nama Toko</label>
                    <input type="text" name="store_name" value="{{ old('store_name', $setting->store_name ?? '') }}" required
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none">
                </div>
                <div class="md:col-span-1">
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Tagline Toko</label>
                    <input type="text" name="store_tagline" value="{{ old('store_tagline', $setting->store_tagline ?? '') }}"
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none"
                        placeholder="Contoh: Oleh-oleh Pesisir Delta Terlengkap">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Deskripsi Toko</label>
                    <textarea name="store_description" rows="3"
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none resize-none">{{ old('store_description', $setting->store_description ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Section 2: Kontak & Lokasi --}}
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-gray-50 bg-gray-50/50">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-xl shadow-sm">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-gray-900 uppercase tracking-tight">Kontak & Lokasi</h3>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-0.5">Informasi Operasional Toko</p>
                    </div>
                </div>
            </div>
            
            <div class="p-6 sm:p-8 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nomor WhatsApp</label>
                        <input type="text" name="store_phone" value="{{ old('store_phone', $setting->store_phone ?? '') }}" required
                            class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none"
                            placeholder="628123456789">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Email Toko</label>
                        <input type="email" name="store_email" value="{{ old('store_email', $setting->store_email ?? '') }}"
                            class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none"
                            placeholder="toko@sidoarjoheritage.com">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Alamat Lengkap</label>
                    <textarea name="store_address" rows="2" required
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none resize-none">{{ old('store_address', $setting->store_address ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Google Maps Embed (Iframe)</label>
                    <textarea name="google_maps_embed" rows="3"
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-[10px] font-mono focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none resize-none"
                        placeholder="Tempelkan kode iframe dari Google Maps di sini...">{{ old('google_maps_embed', $setting->google_maps_embed ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Section 3: Integrasi Pembayaran (Midtrans) --}}
        <div class="bg-gray-900 rounded-[2rem] shadow-xl border border-gray-800 overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-gray-800 bg-black/20">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-orange-600 text-white rounded-2xl flex items-center justify-center text-xl shadow-lg shadow-orange-600/20">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-white uppercase tracking-tight">Payment Gateway</h3>
                        <p class="text-xs text-orange-400 font-bold uppercase tracking-widest mt-0.5">Konfigurasi API Midtrans</p>
                    </div>
                </div>
            </div>
            
            <div class="p-6 sm:p-8 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Client Key</label>
                        <input type="password" name="midtrans_client_key" value="{{ old('midtrans_client_key', $setting->midtrans_client_key ?? '') }}"
                            class="w-full px-5 py-4 bg-gray-800 border border-gray-700 rounded-2xl text-sm text-orange-400 focus:ring-4 focus:ring-orange-600/20 focus:border-orange-600 transition-all outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Server Key</label>
                        <input type="password" name="midtrans_server_key" value="{{ old('midtrans_server_key', $setting->midtrans_server_key ?? '') }}"
                            class="w-full px-5 py-4 bg-gray-800 border border-gray-700 rounded-2xl text-sm text-orange-400 focus:ring-4 focus:ring-orange-600/20 focus:border-orange-600 transition-all outline-none">
                    </div>
                </div>
                <div class="flex items-center gap-4 p-4 bg-gray-800/50 rounded-2xl border border-gray-700">
                    <div class="flex items-center">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="midtrans_is_production" value="1" {{ old('midtrans_is_production', $setting->midtrans_is_production ?? false) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-orange-600"></div>
                        </label>
                    </div>
                    <div>
                        <span class="text-sm font-bold text-white uppercase tracking-tight">Mode Produksi (Live)</span>
                        <p class="text-[10px] text-gray-500 font-medium">Matikan untuk menggunakan mode Sandbox (Testing).</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="pt-4 pb-12">
            <button type="submit" class="w-full sm:w-auto bg-orange-600 text-white px-12 py-4 rounded-2xl font-black text-sm hover:bg-orange-700 transition-all shadow-xl shadow-orange-600/30 flex items-center justify-center gap-3">
                <i class="fa-solid fa-floppy-disk"></i>
                SIMPAN SEMUA PERUBAHAN
            </button>
        </div>
    </form>
</div>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fadeIn { animation: fadeIn 0.4s ease-out forwards; }
</style>
@endsection
