<div>
<section class="py-8 md:py-12 relative overflow-hidden bg-gradient-to-br from-blue-50 via-white to-green-50">
    <!-- Background pattern -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%2303A791" fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-40"></div>
    </div>
    
    <div class="container mx-auto px-4 md:px-6 relative z-10">
        <!-- Compact Header -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold mb-2">
                <span class="text-[#0d3b6f]">Tematik </span>
                <span class="text-[#03A791]">Regulasi</span>
            </h2>
            <p class="text-gray-600">Kompilasi regulasi berdasarkan topik populer</p>
        </div>
     
        <!-- Compact Grid Layout -->
        <div class="max-w-6xl mx-auto">
            @if($tema->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3">
                    @foreach ($tema as $item)
                        <a href="{{ route('documents.index', ['selectedTheme' => $item->theme_id]) }}" 
                           class="group bg-white rounded-lg p-3 shadow-sm hover:shadow-md transition-all duration-200 border border-gray-100 hover:border-blue-200 hover:-translate-y-0.5 text-center">
                            
                            <!-- Simple Icon -->
                            <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-lg mb-2 mx-auto group-hover:bg-blue-200 transition-colors duration-200">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            
                            <!-- Theme Name Only -->
                            <h3 class="text-sm font-medium text-gray-900 group-hover:text-blue-700 transition-colors duration-200 line-clamp-2 leading-tight">
                                {{ $item->theme_name }}
                            </h3>
                            
                            <!-- Optional: Small document count -->
                            @if(isset($item->documents_count) && $item->documents_count > 0)
                                <span class="inline-block mt-1 px-2 py-0.5 text-xs bg-gray-100 text-gray-600 rounded-full">
                                    {{ $item->documents_count }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @else
                <!-- Compact Empty state -->
                <div class="text-center py-8">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 rounded-lg mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Belum Ada Tema Tersedia</h3>
                    <p class="text-gray-600 text-sm">Tema regulasi akan ditampilkan di sini ketika sudah tersedia.</p>
                </div>
            @endif
        </div>
    </div>
</section>
</div>
{{-- <section class="py-12 md:py-16 relative overflow-hidden bg-[#f0f7ff]">
    <!-- Dot pattern background -->
    <div class="absolute inset-0 dot-pattern opacity-50"></div>
    
    <div class="container mx-auto px-4 md:px-6 relative z-10">
      <div class="text-center mb-10">
        <h2 class="text-3xl font-bold mb-2">
          <span class="text-[#0d3b6f]">Tematik </span>
          <span class="text-[#03A791]">Regulasi</span>
        </h2>
        <p class="text-gray-600">Kompilasi regulasi berdasarkan topik populer</p>
      </div>
     
      <div class="container max-w-7xl mx-auto relative z-10 px-4 py-4 md:py-8 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
        <!-- AEOI -->
        @foreach ($tema as $item)
        <a href="#" class="bg-[#FFF5E6] rounded-lg p-4 flex items-center gap-3 hover:shadow-md transition-shadow">
          <i class="ri-arrow-left-right-line text-2xl text-[#1a5ba8]"></i>
          <span class="font-medium text-black">{{ $item->theme_name }}</span>
        </a>
        @endforeach
        <!-- BMN -->
       
      </div>
 
      
    </div>
  </section>
</div> --}}
