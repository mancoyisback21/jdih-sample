<?php

namespace App\Livewire\Components\Layout;

use Livewire\Component;
use App\Models\Theme;
use App\Models\Document;

class Tematik extends Component
{
    public $tema;
    
    public function mount()
    {
        // Ambil tema yang memiliki dokumen dan hitung jumlah dokumen per tema
        $this->tema = Theme::withCount(['documents' => function($query) {
            $query->where('publish', true);
        }])
        ->having('documents_count', '>', 0)
        ->orderBy('documents_count', 'desc')
        ->get();
    }

    public function render()
    {
        return view('livewire.components.layout.tematik', [
            'tema' => $this->tema
        ]);
    }
}
