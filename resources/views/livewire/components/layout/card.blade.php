<div>
<section class="bg-white -mt-4">
  <div class="container max-w-7xl mx-auto relative z-10 px-4 py-4 md:py-8">
      <!-- Accolades Section -->
      <div class="bg-mint rounded-3xl p-6 md:p-10 shadow-sm">
        <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
          <!-- Left Text -->
          <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow hover:shadow-lg transition duration-300">
              <div class="flex items-center gap-4 mb-4">
                  <div class="p-3 rounded-full bg-emerald-100 text-emerald-600">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                      </svg>
                  </div>
                  <div>
                      <h3 class="text-gray-800 font-semibold text-sm uppercase">Sistem Informasi</h3>
                      <p class="text-gray-500 text-xs">Jaringan Dokumentasi Hukum</p>
                  </div>
              </div>
              <div>
                  <p class="text-3xl font-bold text-emerald-600">#1</p>
                  <p class="text-sm text-gray-600 mt-1">Platform Hukum Digital</p>
              </div>
          </div>
          <!-- Awards Container -->
         <div class="md:w-3/4 grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Card 1 - Documents -->
    <a href="{{ route('documents.index') }}" class="bg-white rounded-2xl p-6 border border-gray-200 shadow hover:shadow-lg transition duration-300 block group">
        <div class="flex items-center gap-4 mb-4">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 group-hover:bg-blue-200 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <h3 class="text-gray-800 font-semibold text-sm uppercase group-hover:text-blue-600 transition-colors">Dokumen Hukum</h3>
                <p class="text-gray-500 text-xs">Peraturan & Regulasi</p>
            </div>
        </div>
        <div>
            <p class="text-3xl font-bold text-blue-600">{{ number_format($documentCount) }}</p>
            <p class="text-sm text-gray-600 mt-1">Total Dokumen</p>
        </div>
    </a>

    <!-- Card 2 - Putusan -->
    <a href="{{ route('putusan.index') }}" class="bg-white rounded-2xl p-6 border border-gray-200 shadow hover:shadow-lg transition duration-300 block group">
        <div class="flex items-center gap-4 mb-4">
            <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 group-hover:bg-indigo-200 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16l3-1m-3 1l-3-1" />
                </svg>
            </div>
            <div>
                <h3 class="text-gray-800 font-semibold text-sm uppercase group-hover:text-indigo-600 transition-colors">Putusan Pengadilan</h3>
                <p class="text-gray-500 text-xs">Yurisprudensi</p>
            </div>
        </div>
        <div>
            <p class="text-3xl font-bold text-indigo-600">{{ number_format($putusanCount) }}</p>
            <p class="text-sm text-gray-600 mt-1">Total Putusan</p>
        </div>
    </a>

    <!-- Card 3 - Monografi -->
    <a href="#" class="bg-white rounded-2xl p-6 border border-gray-200 shadow hover:shadow-lg transition duration-300 block group">
        <div class="flex items-center gap-4 mb-4">
            <div class="p-3 rounded-full bg-amber-100 text-amber-600 group-hover:bg-amber-200 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div>
                <h3 class="text-gray-800 font-semibold text-sm uppercase group-hover:text-amber-600 transition-colors">Monografi Hukum</h3>
                <p class="text-gray-500 text-xs">Buku & Literatur</p>
            </div>
        </div>
        <div>
            <p class="text-3xl font-bold text-amber-600">{{ number_format($monografiCount) }}</p>
            <p class="text-sm text-gray-600 mt-1">Total Monografi</p>
        </div>
    </a>
</div>

        </div>
      </div>
    </div>
  </section>
</div>