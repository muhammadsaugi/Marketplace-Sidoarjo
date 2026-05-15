@extends('layouts.admin')

@section('title', 'Edit Produk: ' . $product->name)
@section('header', 'Edit Produk')

@section('content')
<div class="max-w-4xl">

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
        <p class="font-bold text-sm mb-2"><i class="fa-solid fa-circle-exclamation mr-1"></i> Mohon perbaiki kesalahan berikut:</p>
        <ul class="list-disc pl-5 text-sm space-y-1">
            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- ======== INFO DASAR ======== --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fa-solid fa-box text-orange-500"></i> Informasi Dasar Produk
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required maxlength="200"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0" step="500"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stok (pcs) <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Berat (gram) <span class="text-red-500">*</span></label>
                    <input type="number" name="weight_gram" value="{{ old('weight_gram', $product->weight_gram) }}" required min="1"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi Produk <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="4" required maxlength="3000"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white resize-none">{{ old('description', $product->description) }}</textarea>
                </div>

                {{-- Preview gambar saat ini + upload baru --}}
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Gambar Produk
                        <span class="text-xs font-normal text-gray-400 ml-1">(Kosongkan jika tidak ingin mengubah)</span>
                    </label>
                    @if($product->image)
                    <div class="mb-3 flex items-center gap-3">
                        <img src="{{ Storage::url($product->image) }}" alt="{{ e($product->name) }}"
                            class="w-20 h-20 rounded-xl object-cover border border-gray-200">
                        <span class="text-xs text-gray-400">Gambar saat ini</span>
                    </div>
                    @endif
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 border border-gray-200 rounded-xl p-2 bg-gray-50">
                    <p class="text-xs text-gray-400 mt-1"><i class="fa-solid fa-shield-halved text-green-500 mr-1"></i> Server memverifikasi tipe file secara nyata (anti shell upload).</p>
                </div>

                <div class="flex items-center gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="w-4 h-4 text-orange-600 rounded focus:ring-orange-500">
                        <span class="text-sm font-semibold text-gray-700">Produk Aktif</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }} class="w-4 h-4 text-orange-600 rounded focus:ring-orange-500">
                        <span class="text-sm font-semibold text-gray-700">Best Seller</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- ======== ATRIBUT SPK PEMBELI ======== --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fa-solid fa-brain text-blue-500"></i> Atribut SPK Pembeli (SAW)
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Profil Rasa</label>
                    <select name="taste_profile" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50">
                        @foreach(['gurih','manis','pedas','campuran'] as $tp)
                        <option value="{{ $tp }}" {{ old('taste_profile', $product->taste_profile) == $tp ? 'selected' : '' }}>{{ ucfirst($tp) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Porsi (orang)</label>
                    <input type="number" name="serving_size" value="{{ old('serving_size', $product->serving_size) }}" required min="1" max="100"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Level Gula</label>
                    <select name="sugar_level" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50">
                        @foreach(['rendah','sedang','tinggi'] as $sl)
                        <option value="{{ $sl }}" {{ old('sugar_level', $product->sugar_level) == $sl ? 'selected' : '' }}>{{ ucfirst($sl) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Level Garam</label>
                    <select name="salt_level" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50">
                        @foreach(['rendah','sedang','tinggi'] as $sl)
                        <option value="{{ $sl }}" {{ old('salt_level', $product->salt_level) == $sl ? 'selected' : '' }}>{{ ucfirst($sl) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ketahanan Simpan (hari)</label>
                    <input type="number" name="shelf_life_days" value="{{ old('shelf_life_days', $product->shelf_life_days) }}" required min="1"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tingkat Rasa (1–5)</label>
                    <input type="number" name="taste_level" value="{{ old('taste_level', $product->taste_level ?? 3) }}" min="1" max="5"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white">
                </div>
                <div class="sm:col-span-2 flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="contains_seafood" value="1" {{ old('contains_seafood', $product->contains_seafood) ? 'checked' : '' }} class="w-4 h-4 text-orange-600 rounded">
                        <span class="text-sm text-gray-700">Mengandung Seafood</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="contains_fish" value="1" {{ old('contains_fish', $product->contains_fish) ? 'checked' : '' }} class="w-4 h-4 text-orange-600 rounded">
                        <span class="text-sm text-gray-700">Mengandung Ikan</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- ======== ATRIBUT SPK PENJUAL ======== --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fa-solid fa-chart-line text-green-500"></i> Atribut SPK Penjual (AHP)
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Margin Keuntungan (%)</label>
                    <input type="number" name="profit_margin" value="{{ old('profit_margin', $product->profit_margin) }}" required min="0" max="100" step="0.01"
                        class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50 focus:bg-white">
                    <p class="text-[10px] text-gray-400 mt-1.5 leading-relaxed">
                        <i class="fa-solid fa-circle-info text-blue-500 mr-1"></i> 
                        Rumus: ((Harga Jual - Modal) / Harga Jual) x 100. <br>
                        Nilai ini digunakan AI untuk menentukan prioritas produksi.
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tingkat Kesulitan Produksi</label>
                    <select name="production_difficulty" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 bg-gray-50">
                        @foreach(['mudah','sedang','sulit'] as $pd)
                        <option value="{{ $pd }}" {{ old('production_difficulty', $product->production_difficulty) == $pd ? 'selected' : '' }}>{{ ucfirst($pd) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_stock_surplus" value="1" {{ old('is_stock_surplus', $product->is_stock_surplus) ? 'checked' : '' }} class="w-4 h-4 text-orange-600 rounded">
                        <span class="text-sm text-gray-700">Stok Berlebih</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_material_expensive" value="1" {{ old('is_material_expensive', $product->is_material_expensive) ? 'checked' : '' }} class="w-4 h-4 text-orange-600 rounded">
                        <span class="text-sm text-gray-700">Bahan Baku Mahal</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex items-center gap-4">
            <button type="submit" class="bg-orange-600 text-white font-bold px-8 py-3 rounded-xl hover:bg-orange-700 transition-colors shadow-md shadow-orange-600/20">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700 font-medium text-sm transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
{{-- Pastikan Storage facade digunakan di blade --}}
@php use Illuminate\Support\Facades\Storage; @endphp
@endpush
