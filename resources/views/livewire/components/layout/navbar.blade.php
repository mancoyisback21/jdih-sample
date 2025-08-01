<div x-data="{ mobileMenuOpen: false, scrolled: false }"
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
     :class="scrolled ? 'bg-white/80 backdrop-blur-lg border-b border-gray-200/50 shadow-lg' : 'bg-[#03A791]/90 backdrop-blur-md border-b border-white/20'">
    <!-- Info Bar Atas -->
    <div x-show="!scrolled"
         x-transition:enter="transition ease-out duration-450"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="w-full bg-[#026e5e] text-white text-sm py-2 px-4 flex flex-col md:flex-row items-center justify-between gap-2 transition-all duration-500 will-change-transform">
        <div class="flex items-center gap-10 max-w-7xl mx-auto px-4">
            <span class="flex items-center gap-1"><svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 12.414a2 2 0 00-2.828 0l-4.243 4.243M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>Jl. HR Rasuna Said Blok X5 Kav 4-9, Jakarta</span>
            <span class="flex items-center gap-1"><svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm16 0a2 2 0 00-2-2h-2a2 2 0 00-2 2v14a2 2 0 002 2h2a2 2 0 002-2V5z"/></svg>Telp: (021) 12345678</span>
        </div>
        <div class="flex items-center gap-3 max-w-7xl mx-auto px-4">
            <a href="https://facebook.com" target="_blank" class="hover:text-[#03A791]" title="Facebook"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.522-4.477-10-10-10S2 6.478 2 12c0 5 3.657 9.127 8.438 9.877v-6.987h-2.54v-2.89h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.242 0-1.632.771-1.632 1.562v1.875h2.773l-.443 2.89h-2.33v6.987C18.343 21.127 22 17 22 12z"/></svg></a>
            <a href="https://twitter.com" target="_blank" class="hover:text-[#03A791]" title="Twitter"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.59-2.47.69a4.3 4.3 0 001.88-2.37 8.59 8.59 0 01-2.72 1.04A4.28 4.28 0 0016.11 4c-2.37 0-4.29 1.92-4.29 4.29 0 .34.04.67.11.99C7.69 8.99 4.07 7.13 1.64 4.15c-.37.64-.58 1.39-.58 2.19 0 1.51.77 2.85 1.94 3.63-.72-.02-1.4-.22-1.99-.55v.06c0 2.11 1.5 3.87 3.5 4.27-.36.1-.74.16-1.13.16-.28 0-.54-.03-.8-.08.54 1.68 2.11 2.9 3.97 2.93A8.6 8.6 0 012 19.54a12.13 12.13 0 006.56 1.92c7.88 0 12.2-6.53 12.2-12.2 0-.19-.01-.37-.02-.56A8.72 8.72 0 0024 4.59a8.48 8.48 0 01-2.54.7z"/></svg></a>
            <a href="https://instagram.com" target="_blank" class="hover:text-[#03A791]" title="Instagram"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 1.5A4.25 4.25 0 003.5 7.75v8.5A4.25 4.25 0 007.75 20.5h8.5a4.25 4.25 0 004.25-4.25v-8.5A4.25 4.25 0 0016.25 3.5h-8.5zm4.25 2.25a6.25 6.25 0 110 12.5 6.25 6.25 0 010-12.5zm0 1.5a4.75 4.75 0 100 9.5 4.75 4.75 0 000-9.5zm6.5 1.25a1.25 1.25 0 110 2.5 1.25 1.25 0 010-2.5z"/></svg></a>
        </div>
    </div>
    <!-- END Info Bar Atas -->

    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 gap-4">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center h-full">
                {{-- <div class="h-18 w-auto bg-white rounded-lg flex items-center justify-center"> --}}
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('images/jdihHUK.png') }}" alt="JDIH Kemenkes" class="h-16 w-auto">
                </a>
            {{-- </div> --}}
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex flex-1 justify-center items-center gap-2">
                <a href="{{ route('home') }}"
                   class="nav-link px-4 py-2 rounded-lg text-base font-medium transition-all duration-200"
                   :class="scrolled ? 'text-gray-700 hover:text-[#03A791] hover:bg-gray-100' : 'text-white hover:text-gray-200 hover:bg-white/10'"
                   data-route="home">Beranda</a>
                <a href="{{ route('documents.index') }}"
                   class="nav-link px-4 py-2 rounded-lg text-base font-medium transition-all duration-200"
                   :class="scrolled ? 'text-gray-700 hover:text-[#03A791] hover:bg-gray-100' : 'text-white hover:text-gray-200 hover:bg-white/10'"
                   data-route="documents">Dokumen Hukum</a>
                <a href="{{ route('news.index') }}"
                   class="nav-link px-4 py-2 rounded-lg text-base font-medium transition-all duration-200"
                   :class="scrolled ? 'text-gray-700 hover:text-[#03A791] hover:bg-gray-100' : 'text-white hover:text-gray-200 hover:bg-white/10'"
                   data-route="news">Berita</a>
                <!-- Dropdown Menu untuk Konten Lainnya -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                            class="nav-link px-4 py-2 rounded-lg text-base font-medium transition-all duration-200 flex items-center"
                            :class="scrolled ? 'text-gray-700 hover:text-[#03A791] hover:bg-gray-100' : 'text-white hover:text-gray-200 hover:bg-white/10'">
                        Konten Lainnya
                        <svg class="ml-1 h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         @click.away="open = false"
                         class="absolute right-0 mt-2 w-52 bg-white/95 backdrop-blur-lg rounded-xl shadow-lg border border-gray-200/50 py-2 z-50">
                        <a href="#" class="block px-5 py-2 text-base text-gray-700 hover:bg-[#03A791]/10 hover:text-[#03A791] rounded transition-colors duration-200">Artikel</a>
                        <a href="#" class="block px-5 py-2 text-base text-gray-700 hover:bg-[#03A791]/10 hover:text-[#03A791] rounded transition-colors duration-200">Monografi</a>
                        <a href="#" class="block px-5 py-2 text-base text-gray-700 hover:bg-[#03A791]/10 hover:text-[#03A791] rounded transition-colors duration-200">Putusan</a>
                        <a href="#" class="block px-5 py-2 text-base text-gray-700 hover:bg-[#03A791]/10 hover:text-[#03A791] rounded transition-colors duration-200">Kamus Hukum</a>
                        <a href="#" class="block px-5 py-2 text-base text-gray-700 hover:bg-[#03A791]/10 hover:text-[#03A791] rounded transition-colors duration-200">Infografis</a>
                    </div>
                </div>
            </div>

            <!-- Search Bar (Desktop) -->
            <div class="hidden md:flex items-center flex-shrink-0 ml-4">
                <div class="w-64">
                    @livewire('components.navbar-search')
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="flex md:hidden items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="p-2 rounded-md transition-colors duration-200"
                        :class="scrolled ? 'text-gray-700 hover:bg-gray-100' : 'text-white hover:bg-white/10'">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="md:hidden border-t border-white/20 bg-white/95 backdrop-blur-lg">
            <!-- Mobile Search -->
            <div class="px-4 py-3 border-b border-gray-200/50">
                @livewire('components.navbar-search')
            </div>
            <!-- Mobile Navigation Links -->
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}"
                   class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-[#03A791] hover:bg-[#03A791]/10 transition-colors duration-200">Beranda</a>
                <a href="{{ route('documents.index') }}"
                   class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-[#03A791] hover:bg-[#03A791]/10 transition-colors duration-200">Dokumen Hukum</a>
                <a href="{{ route('news.index') }}"
                   class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-[#03A791] hover:bg-[#03A791]/10 transition-colors duration-200">Berita</a>
                <!-- Mobile Submenu -->
                <div x-data="{ mobileSubmenuOpen: false }">
                    <button @click="mobileSubmenuOpen = !mobileSubmenuOpen"
                            class="w-full text-left px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-[#03A791] hover:bg-[#03A791]/10 transition-colors duration-200 flex items-center justify-between">
                        Konten Lainnya
                        <svg class="h-4 w-4 transition-transform duration-200" :class="mobileSubmenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="mobileSubmenuOpen"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform -translate-y-1"
                         x-transition:enter-end="opacity-100 transform translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 transform translate-y-0"
                         x-transition:leave-end="opacity-0 transform -translate-y-1"
                         class="pl-6 space-y-1">
                        <a href="#" class="block px-3 py-2 rounded-md text-sm text-gray-600 hover:text-[#03A791] hover:bg-[#03A791]/10 transition-colors duration-200">Artikel</a>
                        <a href="#" class="block px-3 py-2 rounded-md text-sm text-gray-600 hover:text-[#03A791] hover:bg-[#03A791]/10 transition-colors duration-200">Monografi</a>
                        <a href="#" class="block px-3 py-2 rounded-md text-sm text-gray-600 hover:text-[#03A791] hover:bg-[#03A791]/10 transition-colors duration-200">Putusan</a>
                        <a href="#" class="block px-3 py-2 rounded-md text-sm text-gray-600 hover:text-[#03A791] hover:bg-[#03A791]/10 transition-colors duration-200">Kamus Hukum</a>
                        <a href="#" class="block px-3 py-2 rounded-md text-sm text-gray-600 hover:text-[#03A791] hover:bg-[#03A791]/10 transition-colors duration-200">Infografis</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <script>
        // Active link highlighting
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link[data-route]');
            navLinks.forEach(link => {
                const route = link.getAttribute('data-route');
                if ((route === 'home' && currentPath === '/') || 
                    (route !== 'home' && currentPath.includes(route))) {
                    link.classList.add('active');
                }
            });
        });
    </script>
    <style>
        .nav-link.active {
            @apply font-semibold underline underline-offset-4;
        }
        .backdrop-blur-lg {
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        .backdrop-blur-md {
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        * {
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</div>
