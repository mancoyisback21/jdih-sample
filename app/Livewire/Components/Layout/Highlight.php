<?php

namespace App\Livewire\Components\Layout;

use Livewire\Component;
use App\Models\Document;
use Carbon\Carbon;

class Highlight extends Component
{
    public $activeTab = 'terkini';
    public $perPage = 6;

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        // Terkini berdasarkan data terbaru yang diinput ke database (created_at)
        $terkini = Document::with(['documentType', 'documentStatus'])
            ->where('publish', true)
            ->orderBy('created_at', 'desc')
            ->take($this->perPage)
            ->get();

        // Terpopuler berdasarkan field view di table document
        $terpopuler = Document::with(['documentType', 'documentStatus'])
            ->where('publish', true)
            ->orderBy('view', 'desc')
            ->take($this->perPage)
            ->get();

        return view('livewire.components.layout.highlight', [
            'terkini' => $terkini,
            'terpopuler' => $terpopuler
        ]);
    }
}
