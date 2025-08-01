<div class="flex flex-col h-full bg-white">
    <!-- Header dengan tombol close dan download -->
    <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200 bg-gray-50">
        <h3 class="text-xl font-bold text-gray-800 truncate max-w-[70%]">
            {{ basename($filename) }}
        </h3>
        <div class="flex space-x-3">
            <a href="{{ $url }}" download
               class="flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
               <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
               </svg>
               Download
            </a>
        </div>
    </div>

    <!-- Container utama PDF dengan tinggi maksimal -->
    <div class="flex-1 flex flex-col" style="height: calc(100vh - 120px);">
        <!-- PDF Viewer (Diperbesar) -->
        <iframe 
            src="{{ $url }}#toolbar=0&navpanes=0&scrollbar=0&view=FitH" 
            class="w-full h-full border-0"
            frameborder="0"
            loading="lazy"
            title="PDF Preview - {{ $filename }}"
            style="min-height: 90vh;">
        </iframe>
    </div>

    <!-- Footer sederhana -->
    <div class="px-6 py-3 text-sm text-gray-500 border-t border-gray-200 bg-gray-50">
        <div class="flex justify-between items-center">
            <span class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Scroll untuk melihat halaman berikutnya
            </span>
            <span>
                @if(isset($size))
                    {{ round($size / 1024, 1) }} KB
                @endif
            </span>
        </div>
    </div>
</div>