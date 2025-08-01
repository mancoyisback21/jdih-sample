<?php

namespace App\Livewire\Components\Layout;

use Livewire\Component;
use App\Models\Slider;
use Illuminate\Support\Facades\Storage;

class Hero extends Component
{
    public $activeSlide = 0;
    public $activeSliders = [];

    public function mount()
    {
        // Mengambil slider aktif dan mengurutkan berdasarkan order
        $this->activeSliders = Slider::where('status', 'active')
            ->orderBy('order')
            ->get();
    }

    public function nextSlide()
    {
        if (count($this->activeSliders) > 1) {
            $this->activeSlide = ($this->activeSlide + 1) % count($this->activeSliders);
            $this->dispatch('slideChanged', $this->activeSlide);
        }
    }

    public function prevSlide()
    {
        if (count($this->activeSliders) > 1) {
            $this->activeSlide = ($this->activeSlide - 1 + count($this->activeSliders)) % count($this->activeSliders);
            $this->dispatch('slideChanged', $this->activeSlide);
        }
    }

    public function goToSlide($index)
    {
        if ($index >= 0 && $index < count($this->activeSliders)) {
            $this->activeSlide = $index;
            $this->dispatch('slideChanged', $this->activeSlide);
        }
    }

    public function render()
    {
        return view('livewire.components.layout.hero');
    }
}
