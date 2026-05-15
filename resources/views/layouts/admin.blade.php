<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Sidoarjo Heritage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">

    {{-- ============================================================
         OVERLAY MOBILE (klik untuk tutup sidebar)
    ============================================================ --}}
    <div id="sidebarOverlay"
        onclick="closeSidebar()"
        class="fixed inset-0 bg-black/50 z-20 hidden md:hidden"></div>

    {{-- ============================================================
         SIDEBAR ADMIN
    ============================================================ --}}
    <aside id="adminSidebar"
        class="fixed top-0 left-0 h-full w-64 bg-gray-900 text-white flex flex-col z-30
               -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-800 flex-shrink-0">
            <div class="w-9 h-9 bg-orange-500/20 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-store text-orange-400 text-lg"></i>
            </div>
            <div class="leading-tight">
                <p class="text-base font-extrabold text-white">Admin Panel</p>
                <p class="text-[10px] text-gray-400">Sidoarjo Heritage</p>
            </div>
        </div>

        {{-- Navigation Menu --}}
        <nav class="flex-1 px-3 py-5 space-y-0.5 overflow-y-auto">

            {{-- Helper: active class --}}
            @php
                $current = Route::currentRouteName();

                $navItems = [
                    [
                        'route'  => 'admin.dashboard',
                        'href'   => route('admin.dashboard'),
                        'icon'   => 'fa-gauge',
                        'label'  => 'Dashboard',
                        'match'  => ['admin.dashboard'],
                    ],
                    [
                        'route'  => 'admin.products.index',
                        'href'   => route('admin.products.index'),
                        'icon'   => 'fa-box-open',
                        'label'  => 'Kelola Produk',
                        'match'  => ['admin.products.index','admin.products.create','admin.products.edit','admin.products.show','admin.products.store','admin.products.update','admin.products.destroy'],
                    ],
                    [
                        'route'  => 'admin.categories.index',
                        'href'   => route('admin.categories.index'),
                        'icon'   => 'fa-tags',
                        'label'  => 'Kategori Produk',
                        'match'  => ['admin.categories.index'],
                    ],
                    [
                        'route'  => 'admin.orders.index',
                        'href'   => route('admin.orders.index'),
                        'icon'   => 'fa-cart-flatbed',
                        'label'  => 'Manajemen Pesanan',
                        'match'  => ['admin.orders.index','admin.orders.update'],
                    ],
                    [
                        'route'  => 'admin.spk.index',
                        'href'   => route('admin.spk.index'),
                        'icon'   => 'fa-microchip',
                        'label'  => 'SPK Produksi',
                        'match'  => ['admin.spk.index','admin.spk.calculate'],
                    ],
                    [
                        'route'  => 'admin.testimonials.index',
                        'href'   => route('admin.testimonials.index'),
                        'icon'   => 'fa-comments',
                        'label'  => 'Ulasan Pembeli',
                        'match'  => ['admin.testimonials.index','admin.testimonials.toggle'],
                    ],
                    [
                        'route'  => 'profile.edit',
                        'href'   => route('profile.edit'),
                        'icon'   => 'fa-user-pen',
                        'label'  => 'Edit Profil',
                        'match'  => ['profile.edit'],
                    ],
                    [
                        'route'  => 'admin.settings.index',
                        'href'   => route('admin.settings.index'),
                        'icon'   => 'fa-gear',
                        'label'  => 'Pengaturan',
                        'match'  => ['admin.settings.index','admin.settings.update'],
                    ],
                ];
            @endphp

            @foreach($navItems as $item)
            @php $isActive = in_array($current, $item['match']); @endphp
            <a href="{{ $item['href'] }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium
                    {{ $isActive
                        ? 'bg-orange-500/15 text-orange-400 border border-orange-500/20'
                        : 'text-gray-400 hover:bg-gray-800 hover:text-white border border-transparent' }}">
                <i class="fa-solid {{ $item['icon'] }} w-4 text-sm {{ $isActive ? 'text-orange-400' : 'text-gray-500' }}"></i>
                {{ $item['label'] }}
                @if($isActive)
                <span class="ml-auto w-1.5 h-1.5 bg-orange-400 rounded-full"></span>
                @endif
            </a>
            @endforeach

        </nav>

        {{-- Footer Sidebar: Info User + Logout --}}
        <div class="px-3 py-4 border-t border-gray-800 flex-shrink-0">
            {{-- Info Owner --}}
            <div class="flex items-center gap-3 px-3 py-2 mb-2">
                <div class="w-8 h-8 rounded-full bg-orange-500 text-white flex items-center justify-center font-black text-xs flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'O', 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Owner' }}</p>
                    <p class="text-[10px] text-gray-400 truncate">{{ auth()->user()->email ?? '' }}</p>
                </div>
            </div>

            {{-- Tombol ke Toko --}}
            <a href="{{ route('home') }}" target="_blank"
                class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-gray-400 hover:bg-gray-800 hover:text-white transition-all text-xs font-medium border border-transparent hover:border-gray-700 mb-1">
                <i class="fa-solid fa-arrow-up-right-from-square w-4 text-gray-500 text-xs"></i>
                Lihat Toko
            </a>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-red-400 hover:bg-red-900/30 hover:text-red-300 transition-all text-xs font-medium border border-transparent hover:border-red-800/40">
                    <i class="fa-solid fa-power-off w-4 text-xs"></i>
                    Keluar dari Akun
                </button>
            </form>
        </div>
    </aside>

    {{-- ============================================================
         AREA KONTEN UTAMA
    ============================================================ --}}
    <div class="md:ml-64 min-h-screen flex flex-col">

        {{-- Top Header --}}
        <header class="sticky top-0 z-10 bg-white border-b border-gray-100 px-4 sm:px-6 py-4 flex items-center justify-between shadow-sm">

            {{-- Kiri: Hamburger (mobile) + Judul halaman --}}
            <div class="flex items-center gap-3">
                {{-- Tombol hamburger hanya di mobile --}}
                <button onclick="toggleSidebar()"
                    class="md:hidden p-2 rounded-xl text-gray-600 hover:bg-gray-100 transition-colors focus:outline-none">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <h1 class="text-base sm:text-lg font-extrabold text-gray-900 leading-tight">
                    @yield('header', 'Dashboard')
                </h1>
            </div>

            {{-- Kanan: Info user --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank"
                    class="hidden sm:flex items-center gap-1.5 text-xs font-medium text-gray-500 hover:text-orange-600 transition-colors">
                    <i class="fa-solid fa-store text-xs"></i> Lihat Toko
                </a>
                <div class="flex items-center gap-2 pl-3 border-l border-gray-200">
                    <div class="hidden sm:block text-right">
                        <p class="text-xs font-bold text-gray-900 leading-tight">{{ auth()->user()->name ?? 'Owner' }}</p>
                        <p class="text-[10px] text-gray-400">Administrator</p>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center font-black text-sm">
                        {{ strtoupper(substr(auth()->user()->name ?? 'O', 0, 2)) }}
                    </div>
                </div>
            </div>
        </header>

        {{-- Konten Halaman --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>

    {{-- ============================================================
         SCRIPTS
    ============================================================ --}}
    <script>
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        let sidebarOpen = false;

        function toggleSidebar() {
            sidebarOpen ? closeSidebar() : openSidebar();
        }
        function openSidebar() {
            sidebarOpen = true;
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeSidebar() {
            sidebarOpen = false;
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Tutup jika resize ke desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768 && sidebarOpen) closeSidebar();
        });

        // Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && sidebarOpen) closeSidebar();
        });
    </script>

    @stack('scripts')
</body>
</html>
