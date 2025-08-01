<div>
<div class="bg-gray-50 min-h-screen bg-cover bg-center" style="background-image: url('{{ asset('images/bgweb.jpg') }}')">
    <div class="min-h-screen">
        <div class="max-w-6xl mx-auto px-4 py-6">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm mb-6">
                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 transition-colors">
                    Beranda
                </a>
                <span class="text-gray-400">/</span>
                <a href="{{ route('putusan.index') }}" class="text-blue-600 hover:text-blue-800 transition-colors">
                    Putusan
                </a>
                <span class="text-gray-400">/</span>
                <span class="text-gray-600">{{ $putusan->nomor_putusan }}</span>
            </nav>

            <!-- Putusan Header -->
            <div class="mb-6 bg-white/95 backdrop-blur-sm rounded-lg shadow-lg border border-gray-200 p-6 w-full relative overflow-hidden">
                <!-- Background image dari public -->
                <div class="absolute inset-0 z-0">
                    <img src="{{ asset('images/bg1.png') }}" alt="Background Pattern"
                        class="w-full h-full object-cover object-center opacity-20">
                </div>

                <!-- Judul Putusan -->
                <h1 class="text-3xl font-bold text-gray-900 mb-4 relative z-10">{{ $putusan->judul }}</h1>

                <!-- Metadata -->
                <div class="flex flex-wrap items-center gap-4 mb-6 text-gray-600 relative z-10">
                    @if($putusan->heading)
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>{{ $putusan->heading->heading_name }}</span>
                    </div>
                    @endif

                    @if($putusan->tanggal_putusan)
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h3a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2h3z" />
                        </svg>
                        <span>{{ \Carbon\Carbon::parse($putusan->tanggal_putusan)->format('d M Y') }}</span>
                    </div>
                    @endif

                    @if($putusan->status)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        @if($putusan->status->status_name == 'Berlaku') bg-green-100 text-green-800
                        @elseif($putusan->status->status_name == 'Dicabut') bg-red-100 text-red-800
                        @elseif($putusan->status->status_name == 'Diubah') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ $putusan->status->status_name }}
                    </span>
                    @endif
                </div>

                <!-- Tombol Aksi -->
                <div class="flex gap-3 relative z-10">
                    @if($putusan->attachment_pdf)
                    <button wire:click="downloadDocument"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Unduh ({{ $downloadCount }})
                    </button>

                    <button wire:click="openPdfInNewTab"
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        Baca ({{ $viewCount }})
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
                                @if($putusan->deskripsi)
                                <button onclick="showTab('ringkasan')" class="tab-button border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">
                                    Ringkasan
                                </button>
                                @endif
                                @if($putusan->lampiran)
                                <button onclick="showTab('files')" class="tab-button border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">
                                    Files & Tautan
                                </button>
                                @endif
                            </nav>
                        </div>
                    </div>

                    <!-- Tab Content -->
                    <div id="tinjauan" class="tab-content">
                        <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg border border-gray-200 overflow-hidden">
                            <table class="w-full">
                                <tbody class="divide-y divide-gray-200">
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900 w-1/3">Tipe</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">Putusan Pengadilan</td>
                                    </tr>
                                    @if($putusan->deskripsi)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Judul</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{!! $putusan->deskripsi !!}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->heading)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">T.E.U Badan/Pengarang</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $putusan->heading->heading_name }}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->nomor_putusan)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Nomor Putusan</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $putusan->nomor_putusan }}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->tanggal_putusan)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Tanggal Putusan</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($putusan->tanggal_putusan)->format('d M Y') }}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->type)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Jenis Putusan</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $putusan->type->nama }}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->type && $putusan->type->singkatan)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Singkatan</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $putusan->type->singkatan }}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->tempat_putusan)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Tempat Putusan</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $putusan->tempat_putusan }}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->sumber)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Sumber</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $putusan->sumber }}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->subject)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Subjek Perkara</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $putusan->subject }}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->language)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Bahasa</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $putusan->language->name }}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->penulis)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Penulis</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $putusan->penulis->nama_pengarang }}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->theme)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Tema Hukum</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $putusan->theme->theme_name }}</td>
                                    </tr>
                                    @endif
                                    @if($putusan->status)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Status Hukum</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($putusan->status->status_name == 'Berlaku') bg-green-100 text-green-800
                                                @elseif($putusan->status->status_name == 'Dicabut') bg-red-100 text-red-800
                                                @elseif($putusan->status->status_name == 'Diubah') bg-yellow-100 text-yellow-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ $putusan->status->status_name }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($putusan->deskripsi)
                    <div id="ringkasan" class="tab-content hidden">
                        <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Putusan</h3>
                            <div class="prose max-w-none text-gray-700">
                                {!! $this->formattedDescription !!}
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Statistik -->
                    <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg border border-gray-200 p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistik</h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Dilihat</span>
                                <span class="text-sm font-medium text-gray-900">{{ $viewCount }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Diunduh</span>
                                <span class="text-sm font-medium text-gray-900">{{ $downloadCount }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Tambahan -->
                    @if($putusan->lampiran)
                    <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Lampiran</h3>
                        <p class="text-sm text-gray-700">{{ $putusan->lampiran }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript untuk Tab Switching -->
    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active', 'border-blue-500', 'text-blue-600');
                button.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.remove('hidden');
            
            // Add active class to clicked tab button
            event.target.classList.add('active', 'border-blue-500', 'text-blue-600');
            event.target.classList.remove('border-transparent', 'text-gray-500');
        }
    </script>

    <!-- JavaScript untuk Download dan PDF -->
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('triggerDownload', (event) => {
                const link = document.createElement('a');
                link.href = event.url;
                link.download = '';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });
            
            Livewire.on('openPdfNewTab', (event) => {
                window.open(event.url, '_blank');
            });
        });
    </script>
</div>




         

