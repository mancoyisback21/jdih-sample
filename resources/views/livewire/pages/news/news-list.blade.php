<div>
    <div class="min-h-screen bg-gradient-to-b from-[#f0f7ff] to-white py-6">
        <div class="container max-w-6xl mx-auto relative z-10 px-4 py-4 md:py-6">
            <!-- Header Section -->
            <div class="mb-8 text-center relative pt-12">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-20 h-20 bg-[#03A791]/5 rounded-full blur-2xl"></div>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-[#0d3b6f] mb-3 relative">Berita Kesehatan</h1>
                <p class="text-base md:text-lg text-[#03A791] max-w-xl mx-auto relative">Informasi terkini seputar kesehatan dan kebijakan Kemenkes</p>
            </div>

            <!-- Search and Filter Section -->
            <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-6">
                <div class="flex flex-col md:flex-row gap-3">
                    <!-- Search Box -->
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text" 
                                   wire:model.live="search"
                                   placeholder="Cari berita kesehatan..." 
                                   class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-200 focus:border-[#03A791] focus:ring-1 focus:ring-[#E6F7F5] transition-all duration-300 bg-gray-50 text-sm">
                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
    </svg>
</div>
                        </div>
                    </div>

                    <!-- Category Dropdown -->
                    <div class="relative group">
                        <button class="flex items-center justify-between w-full md:w-56 px-4 py-2.5 rounded-lg border border-gray-200 bg-gray-50 hover:bg-gray-100 transition-colors duration-300 text-sm">
                            <span class="text-gray-600">{{ $category ? ucfirst($category) : 'Semua Kategori' }}</span>
                            <svg class="w-4 h-4 text-gray-400 transform group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    
                        <div class="absolute z-10 w-full md:w-56 mt-1 bg-white rounded-lg shadow-lg border border-gray-200 opacity-0 invisible group-hover:visible group-hover:opacity-100 transition-all duration-300">
                            <div class="p-1">
                                <a href="#" wire:click.prevent="$set('category', '')"
                                   class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-[#E6F7F5] hover:text-[#03A791] rounded-md transition-colors duration-300">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Semua Kategori
                                </a>
                                @foreach($categories as $cat)
                                    <a href="#"
                                       wire:click.prevent="$set('category', '{{ $cat->slug }}')"
                                       class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-[#E6F7F5] hover:text-[#03A791] rounded-md transition-colors duration-300">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                        {{ $cat->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- View Toggle -->
                    <div class="flex space-x-1 bg-gray-50 p-1 rounded-lg">
                        <button wire:click="$set('viewMode', 'grid')" class="p-2 rounded-md hover:bg-white hover:shadow-sm transition-all duration-300 {{ $viewMode === 'grid' ? 'bg-white shadow-sm' : '' }}">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </button>
                        <button wire:click="$set('viewMode', 'list')" class="p-2 rounded-md hover:bg-white hover:shadow-sm transition-all duration-300 {{ $viewMode === 'list' ? 'bg-white shadow-sm' : '' }}">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
  
            <!-- News Grid/List -->
            <div class="grid {{ $viewMode === 'grid' ? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3' : 'grid-cols-1' }} gap-4 md:gap-5">
                @forelse($news as $item)
                <div class="news-item bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:border-[#03A791]/20 transition-all duration-300 transform hover:-translate-y-0.5 {{ $viewMode === 'list' ? 'flex items-start' : '' }}">
                    <div class="relative {{ $viewMode === 'list' ? 'w-1/4 flex-shrink-0' : '' }}">
                        <img src="{{ Storage::url($item->thumbnail_path) ?? 'https://via.placeholder.com/300x180?text=News+Thumbnail' }}" 
                             alt="{{ $item->title }}" 
                             class="w-full {{ $viewMode === 'list' ? 'h-24' : 'h-40' }} object-cover">
                        @if($viewMode === 'grid')
                        <div class="absolute top-2 left-2">
                            <span class="px-2 py-1 text-xs bg-white/90 text-gray-600 rounded-md backdrop-blur-sm">
                                {{ $item->published_at->format('d M Y') }}
                            </span>
                        </div>
                        @endif
                    </div>
                    
                    <div class="p-4 {{ $viewMode === 'list' ? 'flex-1' : '' }}">
                        @if($viewMode === 'list')
                        <div class="flex items-center text-xs text-gray-500 mb-2">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $item->published_at->format('d M Y') }}
                        </div>
                        @endif
                        
                        <h3 class="{{ $viewMode === 'list' ? 'text-base' : 'text-lg' }} font-semibold text-gray-900 mb-2 line-clamp-2 leading-tight">
                            {{ $item->title }}
                        </h3>
                        
                        <div class="flex flex-wrap gap-1 mb-3">
                            @foreach($item->categories->take(2) as $cat)
                            <span class="px-2 py-1 text-xs bg-[#E6F7F5] text-[#03A791] rounded-md">{{ $cat->name }}</span>
                            @endforeach
                            @if($item->categories->count() > 2)
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded-md">+{{ $item->categories->count() - 2 }}</span>
                            @endif
                        </div>
                        
                        <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ Str::limit(strip_tags($item->content), $viewMode === 'list' ? 120 : 100) }}</p>
                        
                        <a href="{{ route('news.show', $item->slug) }}" 
                           class="inline-flex items-center text-sm text-[#03A791] hover:text-[#0d3b6f] transition-colors duration-300 group font-medium">
                            Baca selengkapnya
                            <svg class="w-3 h-3 ml-1 transform group-hover:translate-x-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-16">
                    <div class="max-w-sm mx-auto">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada berita ditemukan</h3>
                        <p class="text-gray-500 text-sm">Coba ubah kata kunci pencarian atau filter kategori</p>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Custom Pagination -->
            @if($news->hasPages())
            <div class="mt-8">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <!-- Results Info -->
                    <div class="text-sm text-gray-600">
                        Menampilkan {{ $news->firstItem() ?? 0 }} - {{ $news->lastItem() ?? 0 }} dari {{ $news->total() }} berita
                    </div>
                    
                    <!-- Pagination Links -->
                    <div class="flex items-center space-x-1">
                        {{-- Previous Page Link --}}
                        @if ($news->onFirstPage())
                            <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </span>
                        @else
                            <a href="{{ $news->previousPageUrl() }}" 
                               class="px-3 py-2 text-sm text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-[#E6F7F5] hover:text-[#03A791] hover:border-[#03A791] transition-all duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </a>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($news->getUrlRange(1, $news->lastPage()) as $page => $url)
                            @if ($page == $news->currentPage())
                                <span class="px-3 py-2 text-sm font-medium text-white bg-[#03A791] rounded-lg">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" 
                                   class="px-3 py-2 text-sm text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-[#E6F7F5] hover:text-[#03A791] hover:border-[#03A791] transition-all duration-300">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($news->hasMorePages())
                            <a href="{{ $news->nextPageUrl() }}" 
                               class="px-3 py-2 text-sm text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-[#E6F7F5] hover:text-[#03A791] hover:border-[#03A791] transition-all duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        @else
                            <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>