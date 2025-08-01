
<div class="bg-gray-50 min-h-screen bg-cover bg-center" style="background-image: url('{{ asset('images/bgweb.jpg') }}')">
        <div class="min-h-screen">
            <div class="max-w-6xl mx-auto px-4 py-6">
                <!-- Breadcrumb -->
                <nav class="flex items-center space-x-2 text-sm mb-6">
                    <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 transition-colors">
                        Beranda
                    </a>
                    <span class="text-gray-400">></span>
                    <a href="{{ route('documents.index') }}" class="text-blue-600 hover:text-blue-800 transition-colors">
                        Dokumen
                    </a>
                    <span class="text-gray-400">></span>
                    <span class="text-gray-600">{{ $document->document_number }}</span>
                </nav>

                <!-- Document Header -->
               <div class="mb-6 bg-white rounded-lg shadow-sm border border-gray-200 p-6 w-full relative overflow-hidden">
    <!-- Background image dari public -->
                    <div class="absolute inset-0 z-0">
                            <img src="{{ asset('images/bg1.png') }}" alt="Background Pattern"
                                class="w-full h-full object-cover object-center opacity-30">
                        </div>

                        <!-- Judul Dokumen -->
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $document->title }}</h1>

                        <!-- Metadata -->
                        <div class="flex flex-wrap items-center gap-4 mb-6 text-gray-600">
                            @if($document->mainEntryHeading)
                            <div class="flex items-center gap-2">
                                <!-- Ikon gedung -->
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span>{{ $document->mainEntryHeading->heading_name }}</span>
                            </div>
                            @endif

                            @if($document->announcement_date)
                            <div class="flex items-center gap-2">
                                <!-- Ikon kalender -->
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h3a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2h3z" />
                                </svg>
                                <span>{{ $document->announcement_date->format('d M Y') }}</span>
                            </div>
                            @endif

                            @if($document->documentStatus)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($document->documentStatus->status_name == 'Berlaku') bg-green-100 text-green-800
                                @elseif($document->documentStatus->status_name == 'Dicabut') bg-red-100 text-red-800
                                @elseif($document->documentStatus->status_name == 'Diubah') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $document->documentStatus->status_name }}
                            </span>
                            @endif
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex gap-3">
                            @if($document->file_path)
                            <button wire:click="downloadDocument"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors font-medium z-10">
                                <!-- Ikon unduh -->
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Unduh
                            </button>

                            <button wire:click="openPdfInNewTab"
                                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors font-medium z-10">
                                <!-- Ikon dokumen -->
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                                Baca
                            </button>
                            @endif
                        </div>
                    </div>


                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Content -->
                    <div class="lg:col-span-2">
                        <!-- Tabs -->
                        <div class="mb-6">
                            <div class="border-b border-gray-200">
                                <nav class="-mb-px flex space-x-8">
                                    <button onclick="showTab('tinjauan')" class="tab-button active border-b-2 border-blue-500 py-2 px-1 text-sm font-medium text-blue-600">
                                        Tinjauan
                                    </button>
                                    @if($document->description2)
                                    <button onclick="showTab('ringkasan')" class="tab-button border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">
                                        Ringkasan
                                    </button>
                                    @endif
                                    @if($document->versions->count() > 0)
                                    <button onclick="showTab('files')" class="tab-button border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">
                                        Files & Tautan
                                    </button>
                                    @endif
                                    <button onclick="showTab('ai')" class="tab-button border-b-2 border-transparent py-2 px-1 text-sm font-medium text-yellow-600 hover:text-yellow-700 hover:border-yellow-300">
                                        ⭐ Tanya AI
                                    </button>
                                </nav>
                            </div>
                        </div>

                        <!-- Tab Content -->
                        <div id="tinjauan" class="tab-content">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                                <table class="w-full">
                                    <tbody class="divide-y divide-gray-200">
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900 w-1/3">Tipe</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">Peraturan Perundang-Undangan</td>
                                        </tr>
                                        @if($document->description)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Judul</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{!! $document->description !!}</td>
                                        </tr>
                                        @endif
                                        @if($document->mainEntryHeading)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">T.E.U Badan/Pengarang</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $document->mainEntryHeading->heading_name }}</td>
                                        </tr>
                                        @endif
                                        @if($document->document_number)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Nomor</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $document->document_number }}</td>
                                        </tr>
                                        @endif
                                         @if($document->document_year)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Tahun</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $document->document_year }}</td>
                                        </tr>
                                        @endif
                                        @if($document->documentType)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Jenis</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $document->documentType->type_name }}</td>
                                        </tr>
                                        @endif
                                            @if($document->documentType)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Singkatan</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $document->documentType->singkatan }}</td>
                                        </tr>
                                        @endif
                                         @if($document->tempat)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Tempat Penetapan</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $document->tempat }}</td>
                                        </tr>
                                        @endif
                                         @if($document->issuance_date)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Tgl. Penetapan</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $document->issuance_date->format('d M Y') }}</td>
                                        </tr>
                                        @endif
                                        @if($document->announcement_date)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Tgl. Pengundangan</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $document->announcement_date->format('d M Y') }}</td>
                                        </tr>
                                        @endif
                                         @if($document->sumber)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Sumber</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $document->sumber }}</td>
                                        </tr>
                                        @endif
                                         @if($document->subject)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900"> Subjek</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $document->subject }}</td>
                                        </tr>
                                        @endif
                                        @if($document->language)
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-6 py-4 text-sm font-medium text-gray-900">Bahasa</td>
                                                <td class="px-6 py-4 text-sm text-gray-700">{{ $document->language->name }}</td>
                                            </tr>
                                        @endif
                                          @if($document->penulis)
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-6 py-4 text-sm font-medium text-gray-900">Lokasi</td>
                                                <td class="px-6 py-4 text-sm text-gray-700">{{ $document->penulis->nama_pengarang}}</td>
                                            </tr>
                                        @endif
                                         @if($document->labels->count() > 0)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Bidang</td>
                                            <td class="px-6 py-4 text-sm">
                                                <div class="flex flex-wrap gap-2">
                                                    @foreach($document->labels as $label)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                        {{ $label->label_name }}
                                                    </span>
                                                    @endforeach
                                                </div>
                                            </td>
                                        </tr>
                                        @endif
                                        @if($document->themes->count() > 0)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Tema</td>
                                            <td class="px-6 py-4 text-sm">
                                                @foreach($document->themes as $theme)
                                                    <a href="#" class="text-blue-600 hover:text-blue-800">{{ $theme->theme_name }}</a>
                                                    @if(!$loop->last), @endif
                                                @endforeach
                                            </td>
                                        </tr>
                                        @endif
                                       
                                        @if($document->attachment)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900"> Lampiran</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $document->attachment }}</td>
                                        </tr>
                                        @endif
                                        
                                        {{-- @if($document->description)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Deskripsi</td>
                                            <td class="px-6 py-4 text-sm text-gray-700">{!! $document->description !!}</td>
                                        </tr>
                                        @endif --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @if($document->description2)
                        <div id="ringkasan" class="tab-content hidden">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                                <div class="prose max-w-none">
                                    {!! $document->description2 !!}
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($document->versions->count() > 0)
                        <div id="files" class="tab-content hidden">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Versi Dokumen</h3>
                                <div class="space-y-3">
                                    @foreach($document->versions as $version)
                                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                        <div>
                                            <h4 class="font-medium text-gray-900">Versi {{ $version->version_number }}</h4>
                                            @if($version->description)
                                            <p class="text-sm text-gray-600">{{ $version->description }}</p>
                                            @endif
                                            @if($version->created_at)
                                            <p class="text-xs text-gray-500">{{ $version->created_at->format('d M Y H:i') }}</p>
                                            @endif
                                        </div>
                                        @if($version->file_path)
                                        <a href="{{ $version->file_path }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            Unduh
                                        </a>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        <div id="ai" class="tab-content hidden">
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                                <div class="text-center py-8">
                                    <div class="mx-auto w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mb-4">
                                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Fitur Tanya AI</h3>
                                    <p class="text-gray-600 mb-4">Tanyakan apapun tentang dokumen ini kepada AI assistant kami.</p>
                                    <button class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 transition-colors font-medium">
                                        Mulai Bertanya
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Statistics -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="font-semibold text-gray-900 mb-4">Statistik</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Dilihat</span>
                                    <span class="text-sm font-medium text-gray-900">{{ number_format($viewCount) }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Diunduh</span>
                                    <span class="text-sm font-medium text-gray-900">{{ number_format($downloadCount) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Rating Section -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="font-semibold text-gray-900 mb-4">Nilai Pengalaman Anda</h3>
                            <div class="flex justify-center mb-4" id="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                <svg class="w-6 h-6 text-gray-300 hover:text-yellow-400 cursor-pointer transition-colors star" data-rating="{{ $i }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                @endfor
                            </div>
                            <p class="text-sm text-gray-600 text-center">
                                Berikan nilai anda untuk pengalaman dan kemudahan memperoleh informasi yang kami berikan. Masukan anda
                                membantu kami berubah menjadi lebih baik.
                            </p>
                        </div>

                        <!-- Share Section -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="font-semibold text-gray-900 mb-4">Bagikan</h3>
                            <div class="flex justify-center gap-3">
                                <button onclick="shareToFacebook()" class="p-2 border border-gray-300 rounded-md hover:bg-blue-50 transition-colors">
                                    <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M20 10c0-5.523-4.477-10-10-10S0 4.477 0 10c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V10h2.54V7.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V10h2.773l-.443 2.89h-2.33v6.988C16.343 19.128 20 14.991 20 10z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                                <button onclick="shareToTwitter()" class="p-2 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                                    <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.29 18.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0020 3.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.073 4.073 0 01.8 7.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 010 16.407a11.616 11.616 0 006.29 1.84"></path>
                                    </svg>
                                </button>
                                <button onclick="shareToLinkedIn()" class="p-2 border border-gray-300 rounded-md hover:bg-blue-50 transition-colors">
                                    <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H2.328C1.595 1 1 1.581 1 2.298v15.403C1 18.418 1.595 19 2.328 19h15.34c.734 0 1.332-.582 1.332-1.299V2.298C19 1.581 18.402 1 17.668 1z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                                <button onclick="copyToClipboard()" class="p-2 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PDF Preview Modal -->
        @if($document->file_path)
        <div id="pdfModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg max-w-6xl w-full max-h-[90vh] overflow-hidden">
                    <div class="flex justify-between items-center p-4 border-b">
                        <h3 class="text-lg font-semibold">Preview Dokumen</h3>
                        <button onclick="closePdfModal()" class="text-gray-500 hover:text-gray-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="p-4">
                        <iframe src="{{ asset($document->file_path) }}" class="w-full h-96" frameborder="0"></iframe>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if ($showPdfModal)
        <div class="fixed inset-0 bg-black bg-opacity-60 flex justify-center items-center z-50">
            <div class="bg-white p-4 rounded shadow-md max-w-4xl w-full h-[80vh] relative">
                <button wire:click="closePdfModal" class="absolute top-2 right-2 text-red-600 font-bold text-xl">×</button>
                <iframe src="{{ asset($pdfUrl) }}" class="w-full h-full rounded border" frameborder="0"></iframe>
            </div>
        </div>
    @endif
        <script>
            // Tab functionality
            function showTab(tabName) {
                // Hide all tab contents
                const tabContents = document.querySelectorAll('.tab-content');
                tabContents.forEach(content => {
                    content.classList.add('hidden');
                });

                // Remove active class from all tab buttons
                const tabButtons = document.querySelectorAll('.tab-button');
                tabButtons.forEach(button => {
                    button.classList.remove('active', 'border-blue-500', 'text-blue-600');
                    button.classList.add('border-transparent', 'text-gray-500');
                });

                // Show selected tab content
                document.getElementById(tabName).classList.remove('hidden');

                // Add active class to clicked tab button
                event.target.classList.add('active', 'border-blue-500', 'text-blue-600');
                event.target.classList.remove('border-transparent', 'text-gray-500');
            }

            // Star rating functionality
            const stars = document.querySelectorAll('.star');
            let currentRating = 0;

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    currentRating = parseInt(this.dataset.rating);
                    updateStars();
                    // Here you can add AJAX call to save rating
                    // Livewire.emit('saveRating', currentRating);
                });

                star.addEventListener('mouseenter', function() {
                    const hoverRating = parseInt(this.dataset.rating);
                    highlightStars(hoverRating);
                });
            });

            document.getElementById('rating-stars').addEventListener('mouseleave', function() {
                updateStars();
            });

            function updateStars() {
                stars.forEach((star, index) => {
                    if (index < currentRating) {
                        star.classList.remove('text-gray-300');
                        star.classList.add('text-yellow-400');
                    } else {
                        star.classList.remove('text-yellow-400');
                        star.classList.add('text-gray-300');
                    }
                });
            }

            function highlightStars(rating) {
                stars.forEach((star, index) => {
                    if (index < rating) {
                        star.classList.remove('text-gray-300');
                        star.classList.add('text-yellow-400');
                    } else {
                        star.classList.remove('text-yellow-400');
                        star.classList.add('text-gray-300');
                    }
                });
            }

            // PDF Preview functionality
            function openPdfModal() {
                @if($document->file_path)
                document.getElementById('pdfModal').classList.remove('hidden');
                @endif
            }

            function closePdfModal() {
                document.getElementById('pdfModal').classList.add('hidden');
            }

            // Share functionality
            function shareToFacebook() {
                const url = encodeURIComponent(window.location.href);
                const title = encodeURIComponent('{{ $document->title }}');
                window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
            }

            function shareToTwitter() {
                const url = encodeURIComponent(window.location.href);
                const title = encodeURIComponent('{{ $document->title }}');
                window.open(`https://twitter.com/intent/tweet?url=${url}&text=${title}`, '_blank', 'width=600,height=400');
            }

            function shareToLinkedIn() {
                const url = encodeURIComponent(window.location.href);
                window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank', 'width=600,height=400');
            }

            function copyToClipboard() {
                navigator.clipboard.writeText(window.location.href).then(function() {
                    alert('Link berhasil disalin ke clipboard!');
                });
            }

            // Removed the view count update section that was causing the route error

            // Handle download trigger from Livewire
            document.addEventListener('livewire:init', () => {
                Livewire.on('triggerDownload', (event) => {
                    const url = event.url;
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = '';
                    link.target = '_blank';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                });
                
                // Handle PDF opening in new tab
                Livewire.on('openPdfNewTab', (event) => {
                    window.open(event.url, '_blank');
                });
            });
        </script>
    
</div>

         

