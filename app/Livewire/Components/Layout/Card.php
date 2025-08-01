<?php

namespace App\Livewire\Components\Layout;

use Livewire\Component;
use App\Models\Document;
use App\Models\Putusan;
use App\Models\Monografi;

class Card extends Component
{
    public function render()
    {
        $documentCount = Document::where('publish', true)->count();
        $putusanCount = Putusan::where('publish', true)->count();
        $monografiCount = Monografi::where('publish', true)->count();

        return view('livewire.components.layout.card', [
            'documentCount' => $documentCount,
            'putusanCount' => $putusanCount,
            'monografiCount' => $monografiCount
        ]);
    }
}
