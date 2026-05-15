@extends('layouts.admin')

@section('title', 'Edit Kategori: ' . $category->name)
@section('header', 'Edit Kategori')

@section('content')
<div class="max-w-3xl">
    {{-- Back Link --}}
    <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-orange-600 transition-colors mb-6 group">
        <i class="fa-solid fa-arrow-left transition-transform group-hover:-translate-x-1"></i>
        Kembali ke Daftar
    </a>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
            <div>
                <h3 class="text-xl font-black text-gray-900 uppercase tracking-tight">Update Kategori</h3>
                <p class="text-xs text-gray-400 mt-1 uppercase tracking-widest font-bold">Mengubah data #{{ $category->id }}</p>
            </div>
            <div class="text-right">
                <span class="block text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Dibuat Pada</span>
                <span class="text-xs font-bold text-gray-900">{{ $category->created_at->format('d M Y') }}</span>
            </div>
        </div>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama Kategori --}}
            <div class="space-y-2">
                <label for="name" class="block text-xs font-black text-gray-400 uppercase tracking-[0.2em]">Nama Kategori <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required maxlength="100"
                    placeholder="Masukkan nama kategori"
                    class="block w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white transition-all outline-none @error('name') border-red-500 @enderror">
                <p class="text-[10px] text-gray-400 font-medium">Slug saat ini: <span class="font-mono">{{ $category->slug }}</span></p>
                @error('name')
                    <p class="text-[10px] text-red-500 font-bold mt-1 uppercase tracking-wider">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="space-y-2">
                <label for="description" class="block text-xs font-black text-gray-400 uppercase tracking-[0.2em]">Deskripsi Singkat</label>
                <textarea name="description" id="description" rows="4" maxlength="1000"
                    placeholder="Berikan penjelasan singkat mengenai kategori ini..."
                    class="block w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white transition-all outline-none resize-none @error('description') border-red-500 @enderror">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-[10px] text-red-500 font-bold mt-1 uppercase tracking-wider">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="pt-4 flex flex-col sm:flex-row gap-3">
                <button type="submit" class="flex-1 bg-blue-600 text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/25 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-sync"></i>
                    PERBARUI DATA
                </button>
                <a href="{{ route('admin.categories.index') }}" class="flex-1 bg-gray-100 text-gray-600 px-8 py-4 rounded-2xl font-black text-sm hover:bg-gray-200 transition-all text-center">
                    BATAL
                </a>
            </div>
        </form>
    </div>

    {{-- Info Tambahan --}}
    <div class="mt-8 p-6 bg-orange-50 rounded-3xl border border-orange-100 flex gap-4 items-start animate-fadeIn">
        <div class="w-10 h-10 rounded-2xl bg-orange-200 text-orange-700 flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-lightbulb"></i>
        </div>
        <div>
            <h4 class="text-sm font-black text-orange-900 uppercase tracking-wide">Tips Keamanan</h4>
            <p class="text-xs text-orange-700/80 leading-relaxed mt-1">Mengubah nama kategori akan secara otomatis memperbarui <b>Slug URL</b> kategori tersebut. Pastikan Anda tidak sering mengubahnya untuk menjaga kualitas SEO situs Anda.</p>
        </div>
    </div>
</div>
@endsection
