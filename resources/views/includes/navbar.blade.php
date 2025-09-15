<!-- Nav -->
<div class="sticky top-0 z-50 flex flex-wrap items-center justify-between py-5 px-4 lg:px-14 bg-white shadow-sm">
    <!-- Kontainer Kiri: Logo dan Menu Toggle -->
    <div class="flex items-center justify-between w-full lg:w-auto">
        <!-- Logo -->
        <a href="{{ route('landing') }}" class="flex items-center gap-2">
            <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo Kecamatan UjungBerung" class="h-8 w-8 rounded-full" />
            <p class="text-lg lg:text-xl font-bold">Berita Kecamatan</p>
        </a>
        <!-- Tombol Toggle Menu untuk Mobile -->
        <button class="lg:hidden text-primary text-2xl focus:outline-none" id="menu-toggle">
            ☰
        </button>
    </div>

    <!-- Menu Navigasi & Search/Login -->
    <div id="menu" class="hidden flex-col lg:flex lg:flex-row lg:items-center lg:gap-10 w-full lg:w-auto mt-5 lg:mt-0">
        <!-- Menu Navigasi Utama -->
        <ul class="flex flex-col lg:flex-row items-start lg:items-center gap-4 font-medium text-base w-full lg:w-auto">
            <li><a href="{{ route('landing') }}" class="{{ request()->is('/') ? 'text-primary' : '' }} hover:text-gray-600">Beranda</a></li>
            @foreach (\App\Models\NewsCategory::all() as $category)
            <li><a href="{{ route('news.category', $category->slug) }}" class="{{ request()->is($category->slug) ? 'text-primary' : '' }} hover:text-primary">{{ $category->title }}</a></li>
            @endforeach
        </ul>

        <!-- Search dan Login (Tetap Tersembunyi di Mobile, Muncul di Desktop) -->
        <div class="flex items-center gap-2 mt-4 lg:mt-0 w-full lg:w-auto relative">
            <div class="relative w-full lg:w-auto">
                <input type="text" placeholder="Cari berita..."
                    class="border border-slate-300 rounded-full px-4 py-2 pl-8 w-full text-sm font-normal focus:outline-none focus:ring-primary focus:border-primary"
                    id="searchInput" />
                <!-- Icon Search -->
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.getElementById('menu-toggle');
        const menu = document.getElementById('menu');

        menuToggle.addEventListener('click', function() {
            menu.classList.toggle('hidden');
            menu.classList.toggle('flex'); // Tambahkan flex saat terlihat
            menu.classList.toggle('flex-col'); // Pastikan tetap flex-col di mobile
        });

        // Optional: Close menu when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (!menu.contains(event.target) && !menuToggle.contains(event.target) && window.innerWidth < 1024) {
                if (!menu.classList.contains('hidden')) {
                    menu.classList.add('hidden');
                    menu.classList.remove('flex');
                    menu.classList.remove('flex-col');
                }
            }
        });

        // Optional: Re-hide menu on resize if it was open for mobile
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) { // Equivalent to lg breakpoint
                menu.classList.remove('hidden');
                menu.classList.add('flex');
                menu.classList.remove('flex-col'); // Remove flex-col on large screens
            } else {
                // Keep hidden on smaller screens unless toggled
                if (menu.classList.contains('flex')) { // If it's currently visible
                    // Do nothing, let user decide to keep it open or close
                } else {
                    menu.classList.add('hidden');
                    menu.classList.remove('flex');
                    menu.classList.remove('flex-col');
                }
            }
        });
    });
</script>