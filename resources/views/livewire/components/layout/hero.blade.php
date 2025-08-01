<div class="relative h-[80vh] bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 overflow-hidden -mt-20 pt-20 group">
    <!-- Carousel Container -->
    <div class="container mx-auto px-0 lg:px-0 h-full w-full">
        @if(count($activeSliders) > 0)
            @foreach($activeSliders as $index => $slider)
                <div @if($activeSlide !== $index) style="display:none" @endif class="absolute inset-0 h-full w-full flex items-center justify-center transition-opacity duration-700">
                    <!-- Gambar background dengan animasi zoom idle -->
                    @if($slider->image_url)
                        <img src="{{ Storage::url($slider->image_url) }}"
                             alt="{{ $slider->title_part_1 }} {{ $slider->title_part_2 }}"
                             class="absolute inset-0 w-full h-full object-cover object-center z-0 transition-transform duration-[3000ms] ease-in-out will-change-transform hero-zoom-image"
                             style="height:100%; width:100%;"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent z-10"></div>
                        <!-- Puzzle effect overlay -->
                        <div class="absolute inset-0 z-20 pointer-events-none" id="puzzle-effect-{{ $index }}"></div>
                    @else
                        <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-blue-400 to-purple-500 z-0"></div>
                    @endif
                    <!-- Konten overlay di kiri -->
                    <div class="relative z-30 w-full h-full flex items-center justify-start px-4 lg:px-16 pt-2">
                        <div class="max-w-xl w-full text-left text-white space-y-6 bg-black/30 rounded-xl p-8 backdrop-blur-sm mr-auto animate-fade-in-up">
                            <div class="space-y-3">
                                @if($slider->title_part_1)
                                    <h1 class="text-3xl lg:text-4xl xl:text-5xl font-bold leading-tight animate-fade-in-up">
                                        {{ $slider->title_part_1 }}
                                    </h1>
                                @endif
                                @if($slider->title_part_2)
                                    <h2 class="text-2xl lg:text-3xl xl:text-4xl font-bold text-yellow-400 leading-tight animate-fade-in-up animation-delay-200">
                                        {{ $slider->title_part_2 }}
                                    </h2>
                                @endif
                            </div>
                            @if($slider->description)
                                <p class="text-base lg:text-lg text-gray-200 max-w-2xl mr-auto leading-relaxed animate-fade-in-up animation-delay-400">
                                    {{ $slider->description }}
                                </p>
                            @endif
                            <div class="flex flex-col sm:flex-row gap-4 pt-4 justify-start animate-fade-in-up animation-delay-600">
                                @if($slider->button_label_1 && $slider->button_label_1)
                                    <a href="{{ $slider->button_link_1 }}"
                                       class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                        {{ $slider->button_label_1 }}
                                    </a>
                                @endif
                                @if($slider->button_label_2 && $slider->button_label_2)
                                    <a href="{{ $slider->button_link_2 }}"
                                       class="inline-flex items-center px-6 py-3 bg-transparent border-2 border-white text-white hover:bg-white hover:text-blue-900 font-semibold rounded-lg transition-all duration-300 transform hover:scale-105">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                        {{ $slider->button_label_2 }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
        @endif
    </div>

    <!-- Carousel Controls & Progress Bar -->
    @if(count($activeSliders) > 1)
        <button wire:click="prevSlide" class="absolute left-4 lg:left-8 top-1/2 transform -translate-y-1/2 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white p-3 rounded-full transition-all duration-300 hover:scale-110 z-30 shadow-lg opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 transition-opacity duration-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button wire:click="nextSlide" class="absolute right-4 lg:right-8 top-1/2 transform -translate-y-1/2 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white p-3 rounded-full transition-all duration-300 hover:scale-110 z-30 shadow-lg opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 transition-opacity duration-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        <div class="absolute bottom-0 left-0 w-full h-2 bg-black/20 z-30">
            <div class="flex h-full">
                @foreach($activeSliders as $index => $slider)
                    <div class="flex-1 relative overflow-hidden border-r border-black/10 last:border-r-0">
                        <div class="w-full h-full bg-white/20"></div>
                        <div 
                            @if($activeSlide === $index) wire:poll.5s="nextSlide" @endif
                            class="absolute top-0 left-0 h-full bg-gray-400 shadow-sm hero-progress-bar @if($activeSlide === $index) hero-progress-animate @endif"
                            style="width: 100%; transform: scaleX(0); transform-origin: left;"></div>
                        <div @if($activeSlide > $index) style="width:100%" @else style="display:none" @endif class="absolute top-0 left-0 w-full h-full bg-gray-500"></div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <style>
    @keyframes fade-in-up {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up { animation: fade-in-up 0.8s ease-out forwards; }
    .animation-delay-200 { animation-delay: 0.2s; opacity: 0; }
    .animation-delay-400 { animation-delay: 0.4s; opacity: 0; }
    .animation-delay-600 { animation-delay: 0.6s; opacity: 0; }
    .hero-zoom-image {
        animation: hero-zoom 8s ease-in-out infinite alternate;
    }
    @keyframes hero-zoom {
        from { transform: scale(1); }
        to { transform: scale(1.08); }
    }
    /* Puzzle effect animation */
    .puzzle-piece {
        position: absolute;
        background: rgba(255,255,255,0.12);
        border-radius: 4px;
        opacity: 0;
        animation: puzzle-in 0.7s forwards;
    }
    @keyframes puzzle-in {
        from { opacity: 0; transform: scale(1.5) rotate(8deg); }
        to { opacity: 0.7; transform: scale(1) rotate(0deg); }
    }
    .hero-progress-animate {
        animation: hero-progress-bar 5s linear forwards;
    }
    @keyframes hero-progress-bar {
        from { transform: scaleX(0); }
        to { transform: scaleX(1); }
    }
    </style>
    <script>
    // Hapus seluruh logic timeout auto-slide, biarkan hanya puzzle effect dan nav hover
    document.addEventListener('DOMContentLoaded', function () {
        let lastPuzzleIndex = -1;
        function stopProgress() {}
        function resumeProgress() {}
        // Puzzle effect
        function showPuzzleEffect(idx) {
            if (lastPuzzleIndex === idx) return;
            lastPuzzleIndex = idx;
            const container = document.getElementById('puzzle-effect-' + idx);
            if (!container) return;
            container.innerHTML = '';
            const rows = 4, cols = 8;
            for (let r = 0; r < rows; r++) {
                for (let c = 0; c < cols; c++) {
                    const piece = document.createElement('div');
                    piece.className = 'puzzle-piece';
                    piece.style.left = (c * 100 / cols) + '%';
                    piece.style.top = (r * 100 / rows) + '%';
                    piece.style.width = (100 / cols) + '%';
                    piece.style.height = (100 / rows) + '%';
                    piece.style.animationDelay = ((r + c) * 0.04) + 's';
                    container.appendChild(piece);
                }
            }
            setTimeout(() => {
                if (container) container.innerHTML = '';
            }, 900);
        }
        window.stopHeroProgress = stopProgress;
        window.resumeHeroProgress = resumeProgress;
        window.livewire.on('slideChanged', idx => {
            showPuzzleEffect(idx);
        });
        // Show/hide nav on hover/focus
        const group = document.querySelector('.group');
        if (group) {
            group.addEventListener('mouseenter', () => {
                document.querySelectorAll('.group .opacity-0').forEach(el => el.classList.add('opacity-100'));
            });
            group.addEventListener('mouseleave', () => {
                document.querySelectorAll('.group .opacity-0').forEach(el => el.classList.remove('opacity-100'));
            });
        }
        // Puzzle effect on first load
        showPuzzleEffect({{ $activeSlide }});
    });
    </script>
</div>