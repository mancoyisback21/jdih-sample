<div class="bg-gray-50 min-h-screen bg-cover bg-center -mt-16" >
    <!-- Hero Section dengan desain yang lebih modern -->
    <div class="relative bg-gradient-to-r from-[#A1D1B1] via-[#8BC5A3] to-[#75B995] overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 bg-black/10">
           <img src="{{ asset('images/bbpp.jpg') }}" alt="Background Pattern"class="w-full h-full object-cover object-center opacity-50">
        </div>
        
        <div class="relative container mx-auto px-4 py-16 lg:py-20">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/90 text-sm font-medium mb-6">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    Sistem Informasi Hukum
                </div>
                <h1 class="text-4xl lg:text-5xl font-bold text-white mb-6 leading-tight">
                   Peraturan Perundang-Undangan
                </h1>
                <p class="text-xl text-blue-100 mb-8 leading-relaxed max-w-2xl mx-auto">
                    Temukan dan akses berbagai Putusan yang tersedia dalam sistem JDIH Kementerian Kesehatan dengan mudah dan cepat
                </p>
                
                <!-- Quick Stats -->
                <div class="grid grid-cols-1 md:grid-cols-1 gap-6 max-w-2xl mx-auto">
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="text-2xl font-bold text-white">{{ $documents->total() }}</div>
                        <div class="text-blue-100 text-sm">Total Peraturan</div>
                    </div>
                    {{-- <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="text-2xl font-bold text-white">{{ $documentTypes->count() }}</div>
                        <div class="text-blue-100 text-sm">Jenis Putusan</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="text-2xl font-bold text-white">{{ $themes->count() }}</div>
                        <div class="text-blue-100 text-sm">Tema Tersedia</div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-gray-50 min-h-screen bg-cover bg-center" style="background-image: url('{{ asset('images/bgweb.jpg') }}')">
        <div class="container max-w-7xl mx-auto px-4 py-8 lg:py-12">
            <!-- Advanced Search and Filter Section -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 mb-8 overflow-hidden">
                <!-- Filter Header -->
                <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-[#005598] rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Pencarian & Filter</h2>
                                <p class="text-sm text-gray-600">Gunakan filter untuk menemukan putusan yang Anda cari</p>
                            </div>
                        </div>
                        
                        @if($search || $selectedType || $selectedTheme || $selectedStatus || $selectedYear)
                            <button wire:click="clearFilters" class="inline-flex items-center px-4 py-2 bg-[#871D1D] text-white rounded-lg hover:bg-[#F2B353] transition-colors duration-300 text-sm font-medium">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Hapus Filter
                            </button>
                        @endif
                    </div>
                </div>
                
                <!-- Filter Content -->
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        <!-- Main Search -->
                        <div class="lg:col-span-5">
                            <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">Pencarian Utama</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input 
                                    wire:model.live.debounce.300ms="search" 
                                    type="text" 
                                    id="search" 
                                    class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition-all duration-200" 
                                    placeholder="Cari berdasarkan judul, nomor putusan, atau subjek..."
                                >
                                @if($search)
                                    <button wire:click="$set('search', '')" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                        <svg class="h-5 w-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Year Filter -->
                        <div class="lg:col-span-2">
                            <label for="year" class="block text-sm font-semibold text-gray-700 mb-2">Tahun</label>
                            <select 
                                wire:model.live="selectedYear" 
                                id="year" 
                                class="w-full rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-3 bg-gray-50 focus:bg-white transition-all duration-200"
                            >
                                <option value="">Semua Tahun</option>
                                @foreach($availableYears as $year)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Putusan Type Filter -->
                        <div class="lg:col-span-2">
                            <label for="putusan_type" class="block text-sm font-semibold text-gray-700 mb-2">Jenis Putusan</label>
                            <select 
                                wire:model.live="selectedType" 
                                id="putusan_type" 
                                class="w-full rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-3 bg-gray-50 focus:bg-white transition-all duration-200"
                            >
                                <option value="">Semua Jenis</option>
                                @foreach($documentTypes as $type)
                                    <option value="{{ $type->type_id }}">{{ $type->type_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Theme Filter -->
                        <div class="lg:col-span-2">
                            <label for="theme" class="block text-sm font-semibold text-gray-700 mb-2">Tema</label>
                            <select 
                                wire:model.live="selectedTheme" 
                                id="theme" 
                                class="w-full rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-3 bg-gray-50 focus:bg-white transition-all duration-200"
                            >
                                <option value="">Semua Tema</option>
                                @foreach($themes as $theme)
                                    <option value="{{ $theme->theme_id }}">{{ $theme->theme_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sort Options -->
                        {{-- <div class="lg:col-span-1">
                            <label for="sort" class="block text-sm font-semibold text-gray-700 mb-2">Urutkan</label>
                            <select 
                                wire:model.live="sortDirection" 
                                id="sort" 
                                class="w-full rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-3 bg-gray-50 focus:bg-white transition-all duration-200"
                            >
                                <option value="desc">Terbaru</option>
                                <option value="asc">Terlama</option>
                            </select>
                        </div> --}}
                </div>

                <!-- Active Filter Tags -->
                @if($search || $selectedType || $selectedTheme || $selectedStatus || $selectedYear)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex flex-wrap gap-2">
                            @if($search)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-[#1E5470] text-white border border-[#1E5470]">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    "{{ $search }}"
                                    <button wire:click="$set('search', '')" class="ml-2 text-white hover:text-blue-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </span>
                            @endif
                            
                            @if($selectedYear)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-[#855b98] text-white border border-[#855b98]">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Tahun: {{ $selectedYear }}
                                    <button wire:click="$set('selectedYear', '')" class="ml-2 text-white hover:text-green-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </span>
                            @endif
                            
                            @if($selectedType)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-[#A1D1B1] text-white border border-[#A1D1B1]">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    {{ $documentTypes->where('type_id', $selectedType)->first()?->type_name }}
                                    <button wire:click="$set('selectedType', '')" class="ml-2 text-white hover:text-purple-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </span>
                            @endif
                            
                            @if($selectedTheme)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-orange-50 text-orange-700 border border-orange-200">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    {{ $themes->where('theme_id', $selectedTheme)->first()?->theme_name }}
                                    <button wire:click="$set('selectedTheme', '')" class="ml-2 text-orange-500 hover:text-orange-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Results Section -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Results Header -->
            <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-[#03A791] rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">
                                Hasil Pencarian
                            </h2>
                            <p class="text-sm text-gray-600">
                                Ditemukan <span class="font-semibold text-blue-600">{{ $documents->total() }}</span> putusan
                                @if($search || $selectedType || $selectedTheme || $selectedStatus || $selectedYear)
                                    yang sesuai dengan filter
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Grid - Card Design yang Lebih Simple dan Elegan -->
            @if($documents->count() > 0)
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($documents as $document)
                            <div class="group relative bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden hover:-translate-y-1">
                                <!-- Card Header dengan Gradient -->
                                <div class="relative p-6 pb-4">
                                    <!-- Background Gradient -->
                                    <div class="absolute top-0 left-0 right-0 h-20 bg-white"></div>
                                    
                                    <!-- Status Badges -->
                                    <div class="relative flex items-start justify-between mb-4">
                                        @if($document->documentType)
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-[#A1D1B1] text-white shadow-sm">
                                                {{ $document->documentType->type_name }}
                                            </span>
                                        @endif
                                        
                                        @if($document->documentStatus)
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold shadow-sm
                                                @if($document->documentStatus->status_name == 'Berlaku') bg-[#03A791] text-white
                                                @elseif($document->documentStatus->status_name == 'Dicabut') bg-[#F0A3A3] text-white
                                                @elseif($document->documentStatus->status_name == 'Diubah') bg-[#FFD666] text-white
                                                @else bg-[#FFE666] text-white @endif">
                                                {{ $document->documentStatus->status_name }}
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Title -->
                                    <h3 class="relative text-base text-justify font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors leading-tight">
                                        <a href="{{ route('documents.show', $document->slug) }}" class="hover:underline">
                                            {{ $document->title }}
                                        </a>
                                    </h3>
                                </div>

                                <!-- Card Body -->
                                <div class="px-6 pb-4">
                                    <!-- Metadata dengan Icon yang Lebih Simple -->
                                    <div class="space-y-2 mb-4">
                                        <div class="flex items-center text-sm text-gray-600">
                                            <div class="w-5 h-5 mr-3 flex items-center justify-center">
                                                <div class="w-2 h-2 bg-blue-400 rounded-full"></div>
                                            </div>
                                            <span class="font-medium text-gray-500">No:</span>
                                            <span class="ml-2 text-gray-900 font-medium">{{ $document->document_number }}</span>
                                        </div>
                                        
                                        @if($document->issuance_date)
                                            <div class="flex items-center text-sm text-gray-600">
                                                <div class="w-5 h-5 mr-3 flex items-center justify-center">
                                                    <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                                                </div>
                                                <span class="font-medium text-gray-500">Tanggal:</span>
                                                <span class="ml-2 text-gray-900 font-medium">{{ \Carbon\Carbon::parse($document->issuance_date)->format('d M Y') }}</span>
                                            </div>
                                        @endif
                                        
                                        @if($document->tempat)
                                            <div class="flex items-center text-sm text-gray-600">
                                                <div class="w-5 h-5 mr-3 flex items-center justify-center">
                                                    <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                                                </div>
                                                <span class="font-medium text-gray-500">Tempat:</span>
                                                <span class="ml-2 text-gray-900 font-medium truncate">{{ $document->tempat }}</span>
                                            </div>
                                        @endif
                                        
                                        @if($document->mainEntryHeading)
                                            <div class="flex items-center text-sm text-gray-600">
                                                <div class="w-5 h-5 mr-3 flex items-center justify-center">
                                                    <div class="w-2 h-2 bg-orange-400 rounded-full"></div>
                                                </div>
                                                <span class="font-medium text-gray-500">Instansi:</span>
                                                <span class="ml-2 text-gray-900 font-medium truncate">{{ $document->mainEntryHeading->heading_name }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Description/Subject -->
                                    @if($document->description)
                                     
                                                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                                    <div class="text-[10px] text-gray-600 leading-relaxed text-justify 
                                                                [&>p]:mt-0 [&>p]:mb-0 
                                                                [&>h1]:mt-0 [&>h1]:mb-0 
                                                                [&>h2]:mt-0 [&>h2]:mb-0 
                                                                [&>ul]:mt-0 [&>ul]:mb-0 
                                                                [&>ol]:mt-0 [&>ol]:mb-0 
                                                                [&>div]:mt-0 [&>div]:mb-0">
                                                        {!! $document->description !!}
                                                    </div>
                                                </div>
                                    @endif
                                    
                                    <!-- Themes -->
                                    @if($document->themes && $document->themes->count() > 0)
                                        <div class="flex flex-wrap gap-1 mb-3">
                                            @foreach($document->themes->take(2) as $theme)
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ $theme->theme_name }}
                                                </span>
                                            @endforeach
                                            @if($document->themes->count() > 2)
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-600">
                                                    +{{ $document->themes->count() - 2 }} lainnya
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <!-- Card Footer dengan Design yang Lebih Clean -->
                                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-blue-50 border-t border-gray-100">
                                    <div class="flex items-center justify-between">
                                        <!-- Stats dengan Design Minimalis -->
                                        <div class="flex items-center space-x-4">
                                            <div class="flex items-center text-xs text-gray-500">
                                                <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                                    <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                </div>
                                                <span class="font-medium">{{ number_format($document->view ?? 0) }}</span>
                                            </div>
                                            <div class="flex items-center text-xs text-gray-500">
                                                <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-2">
                                                    <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                </div>
                                                <span class="font-medium">{{ number_format($document->download ?? 0) }}</span>
                                            </div>
                                        </div>
                                        
                                        <!-- CTA Button dengan Design yang Lebih Elegan -->
                                        <a href="{{ route('documents.show', $document->slug) }}" 
                                           class="group/btn inline-flex items-center px-4 py-2 bg-blue-500  text-white text-sm font-medium rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-sm hover:shadow-md transform hover:scale-105">
                                            <span>Detail</span>
                                            <svg class="w-4 h-4 ml-1 transition-transform group-hover/btn:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Enhanced Pagination -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <div class="flex flex-col items-center space-y-4">
                            <!-- Info Text -->
                            <div class="text-center">
                                <p class="text-sm text-gray-600">
                                    Menampilkan <span class="font-semibold text-[#03A791]">{{ $documents->firstItem() ?? 0 }}</span> - 
                                    <span class="font-semibold text-[#03A791]">{{ $documents->lastItem() ?? 0 }}</span> 
                                    dari <span class="font-semibold text-[#03A791]">{{ $documents->total() }}</span> dokumen
                                </p>
                            </div>

                            <!-- Pagination Controls -->
                            @if($documents->hasPages())
                                <div class="flex items-center justify-center space-x-2">
                                    {{-- Previous Button --}}
                                    @if($documents->onFirstPage())
                                        <span class="px-4 py-2 text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                            Sebelumnya
                                        </span>
                                    @else
                                        <button wire:click="previousPage('page')" class="px-4 py-2 text-[#03A791] bg-white border-2 border-[#03A791] rounded-lg hover:bg-[#03A791] hover:text-white transition-all duration-300">
                                            Sebelumnya
                                        </button>
                                    @endif

                                    {{-- Page Numbers --}}
                                    @foreach($documents->getUrlRange(1, $documents->lastPage()) as $page => $url)
                                        @if($page == $documents->currentPage())
                                            <span class="w-10 h-10 bg-[#03A791] text-white rounded-lg flex items-center justify-center font-medium">
                                                {{ $page }}
                                            </span>
                                        @else
                                            <button wire:click="gotoPage({{ $page }}, 'page')" class="w-10 h-10 rounded-lg border-2 border-gray-200 text-gray-700 hover:border-[#03A791] hover:text-[#03A791] transition-all duration-300 flex items-center justify-center font-medium">
                                                {{ $page }}
                                            </button>
                                        @endif
                                    @endforeach

                                    {{-- Next Button --}}
                                    @if($documents->hasMorePages())
                                        <button wire:click="nextPage('page')" class="px-4 py-2 text-[#03A791] bg-white border-2 border-[#03A791] rounded-lg hover:bg-[#03A791] hover:text-white transition-all duration-300">
                                            Selanjutnya
                                        </button>
                                    @else
                                        <span class="px-4 py-2 text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                            Selanjutnya
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <!-- Enhanced Empty State -->
                <div class="p-12 text-center">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak ada putusan ditemukan</h3>
                    <p class="text-gray-600 mb-6 max-w-md mx-auto">
                        @if($search || $selectedType || $selectedTheme || $selectedStatus || $selectedYear)
                            Tidak ada putusan yang sesuai dengan kriteria pencarian Anda. Coba ubah atau hapus beberapa filter.
                        @else
                            Belum ada putusan yang tersedia dalam sistem.
                        @endif
                    </p>
                    
                    @if($search || $selectedType || $selectedTheme || $selectedStatus || $selectedYear)
                        <div class="space-y-3">
                            <button wire:click="clearFilters" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-medium rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-sm hover:shadow-md">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Hapus Semua Filter
                            </button>
                            <p class="text-sm text-gray-500">
                                atau coba kata kunci yang berbeda
                            </p>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>