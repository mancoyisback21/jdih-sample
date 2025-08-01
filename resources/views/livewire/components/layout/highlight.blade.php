<div>
<section class="relative py-8 md:py-12 bg-gradient-to-br from-slate-50 via-white to-blue-50 overflow-hidden -mt-6" style="background-image: url('{{ asset('images/bgweb.jpg') }}')">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, rgba(3,167,145,0.3) 1px, transparent 0); background-size: 20px 20px;"></div>
    </div>
    
    <div class="container max-w-7xl mx-auto relative z-10 px-4">
        <!-- Header Section -->
        <div class="text-center mb-8">
            {{-- <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-r from-[#03A791] to-[#028a77] rounded-xl mb-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div> --}}
            <h2 class="text-3xl font-bold text-[#A1D1B1]">
                Highlight Peraturan
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto mt-4">
                Temukan peraturan terbaru dan terpopuler yang paling relevan untuk kebutuhan Anda
            </p>
        </div>

        <!-- Enhanced Tabs -->
        <div class="flex justify-center mb-8">
            <div class="bg-white rounded-xl p-1.5 shadow-lg border border-gray-100">
                <nav class="flex space-x-1" aria-label="Tabs">
                    <button class="tab-button relative px-6 py-3 text-sm font-semibold rounded-lg transition-all duration-300 text-gray-600 hover:text-[#03A791]" data-tab="terkini">
                        <span class="relative z-10">📅 Terkini</span>
                    </button>
                    <button class="tab-button relative px-6 py-3 text-sm font-semibold rounded-lg transition-all duration-300 text-gray-600 hover:text-[#03A791]" data-tab="terpopuler">
                        <span class="relative z-10">🔥 Terpopuler</span>
                    </button>
                </nav>
            </div>
        </div>

        <!-- Unified Tab Content -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <!-- Tab Content: Terkini -->
            <div id="terkini-content" class="tab-content" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    @php
                        $bgGradients = [
                            'Peraturan Menteri' => 'from-purple-50 to-purple-100 border-purple-200',
                            'Keputusan Menteri' => 'from-orange-50 to-orange-100 border-orange-200',
                            'Instruksi' => 'from-teal-50 to-teal-100 border-teal-200',
                            'Surat Edaran' => 'from-pink-50 to-pink-100 border-pink-200',
                            'Tidak tersedia' => 'from-gray-50 to-gray-100 border-gray-200',
                        ];
                        $iconColors = [
                            'Peraturan Menteri' => 'text-purple-600 bg-purple-100',
                            'Keputusan Menteri' => 'text-orange-600 bg-orange-100',
                            'Instruksi' => 'text-teal-600 bg-teal-100',
                            'Surat Edaran' => 'text-pink-600 bg-pink-100',
                            'Tidak tersedia' => 'text-gray-600 bg-gray-100',
                        ];
                    @endphp
                    @foreach($terkini as $index => $doc)
                        @php
                            $type = $doc->documentType->type_name ?? 'Tidak tersedia';
                            $bgGradient = $bgGradients[$type] ?? 'from-blue-50 to-blue-100 border-blue-200';
                            $iconColor = $iconColors[$type] ?? 'text-blue-600 bg-blue-100';
                        @endphp
                        <article class="group">
                            <a href="{{ route('documents.show', $doc) }}" class="block h-full">
                                <div class="relative h-full bg-gradient-to-br {{ $bgGradient }} border rounded-xl p-4 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                                    <!-- Document Icon -->
                                    <div class="absolute top-3 right-3">
                                        <div class="w-8 h-8 {{ $iconColor }} rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    
                                    <!-- Content -->
                                    <div class="pr-10">
                                        <!-- Date Badge -->
                                        <div class="inline-flex items-center px-3 py-1 bg-white/80 backdrop-blur-sm rounded-full text-xs font-medium text-[#03A791] mb-3">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $doc->announcement_date->format('d M Y') }}
                                        </div>
                                        
                                        <!-- Document Number -->
                                        <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-[#03A791] transition-colors duration-300">
                                            {{ $doc->document_number }}
                                        </h3>
                                        
                                        <!-- Title -->
                                        <p class="text-gray-700 text-sm mb-3 line-clamp-2 leading-relaxed">
                                            {{ $doc->title }}
                                        </p>
                                        
                                        <!-- Type Badge -->
                                        <div class="flex items-center justify-between">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/90 text-gray-800 border">
                                                {{ $type }}
                                            </span>
                                            
                                            <!-- Read More Arrow -->
                                            <div class="w-6 h-6 bg-[#03A791] rounded-full flex items-center justify-center group-hover:bg-[#028a77] transition-colors duration-300">
                                                <svg class="w-3 h-3 text-white group-hover:translate-x-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Tab Content: Terpopuler -->
            <div id="terpopuler-content" class="tab-content" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($terpopuler as $index => $doc)
                        @php
                            $type = $doc->documentType->type_name ?? 'Tidak tersedia';
                            $bgGradient = $bgGradients[$type] ?? 'from-blue-50 to-blue-100 border-blue-200';
                            $iconColor = $iconColors[$type] ?? 'text-blue-600 bg-blue-100';
                        @endphp
                        <article class="group">
                            <a href="{{ route('documents.show', $doc) }}" class="block h-full">
                                <div class="relative h-full bg-gradient-to-br {{ $bgGradient }} border rounded-xl p-4 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                                    <!-- Popular Badge -->
                                    <div class="absolute top-2 left-2">
                                        <div class="bg-gradient-to-r from-red-500 to-orange-500 text-white px-2 py-0.5 rounded-full text-xs font-bold flex items-center">
                                            <svg class="w-2.5 h-2.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                            POPULER
                                        </div>
                                    </div>
                                    
                                    <!-- Document Icon -->
                                    <div class="absolute top-3 right-3">
                                        <div class="w-8 h-8 {{ $iconColor }} rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    
                                    <!-- Content -->
                                    <div class="pr-10 pt-6">
                                        <!-- Date Badge -->
                                        <div class="inline-flex items-center px-3 py-1 bg-white/80 backdrop-blur-sm rounded-full text-xs font-medium text-[#03A791] mb-3">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $doc->announcement_date->format('d M Y') }}
                                        </div>
                                        
                                        <!-- Document Number -->
                                        <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-[#03A791] transition-colors duration-300">
                                            {{ $doc->document_number }}
                                        </h3>
                                        
                                        <!-- Title -->
                                        <p class="text-gray-700 text-sm mb-3 line-clamp-2 leading-relaxed">
                                            {{ $doc->title }}
                                        </p>
                                        
                                        <!-- Type Badge -->
                                        <div class="flex items-center justify-between">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/90 text-gray-800 border">
                                                {{ $type }}
                                            </span>
                                            
                                            <!-- Read More Arrow -->
                                            <div class="w-6 h-6 bg-[#03A791] rounded-full flex items-center justify-center group-hover:bg-[#028a77] transition-colors duration-300">
                                                <svg class="w-3 h-3 text-white group-hover:translate-x-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Enhanced CTA Section -->
        <div class="text-center mt-10">
            <div class="bg-white rounded-2xl p-6 md:p-8 shadow-xl">
                <h3 class="text-xl md:text-2xl font-bold text-[#03A791] mb-3">
                    Jelajahi Lebih Banyak Peraturan
                </h3>
                <p class="text-gray-600 text-base mb-6 max-w-2xl mx-auto">
                    Temukan ribuan peraturan lainnya dengan fitur pencarian dan filter yang canggih
                </p>
                <a href="{{ route('documents.index') }}" class="inline-flex items-center justify-center bg-white text-[#03A791] px-6 py-3 rounded-xl font-semibold hover:bg-gray-50 transition-all duration-300 hover:scale-105 shadow-lg">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Telusuri Semua Dokumen
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.tab-button.active {
    background: linear-gradient(135deg, #03A791, #028a77);
    color: white;
    box-shadow: 0 4px 15px rgba(3, 167, 145, 0.3);
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.tab-content {
    animation: fadeInUp 0.6s ease-out;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    if (!tabButtons.length || !tabContents.length) {
        console.warn('Tab buttons or tab contents not found.');
        return;
    }

    const setActiveTab = (activeButton, activeContent) => {
        // Reset semua button dan content
        tabButtons.forEach(btn => {
            btn.classList.remove('active');
        });
        tabContents.forEach(content => {
            content.style.display = 'none';
        });

        // Aktifkan button dan content yang dipilih
        activeButton.classList.add('active');
        activeContent.style.display = 'block';
    };

    // Event listener untuk klik pada tab button
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const tabId = button.getAttribute('data-tab');
            const content = document.getElementById(`${tabId}-content`);
            if (content) {
                setActiveTab(button, content);
            }
        });
    });

    // Set tab pertama sebagai default aktif
    const firstButton = tabButtons[0];
    const firstTabId = firstButton.getAttribute('data-tab');
    const firstContent = document.getElementById(`${firstTabId}-content`);
    if (firstButton && firstContent) {
        setActiveTab(firstButton, firstContent);
    }
});
</script>
</div>