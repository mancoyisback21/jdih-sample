<?php

namespace App\Livewire\Components;

use App\Models\Document;
use Livewire\Component;
use Illuminate\Support\Facades\Route;

class NavbarSearch extends Component
{
    public $search = '';
    public $showDropdown = false;
    public $results = [];

    public function updatedSearch()
    {
        if (strlen($this->search) >= 2) {
            $this->results = Document::where('publish', true)
                ->search($this->search)
                ->take(5)
                ->get(['document_id', 'title', 'document_number', 'slug'])
                ->map(function($document) {
                    return [
                        'id' => $document->document_id,
                        'title' => $document->title,
                        'document_number' => $document->document_number,
                        'slug' => $document->slug
                    ];
                })
                ->toArray();
        } else {
            $this->results = [];
        }

        $this->showDropdown = count($this->results) > 0 || (strlen($this->search) >= 2 && count($this->results) == 0);
    }

    public function clearSearch()
    {
        $this->search = '';
        $this->results = [];
        $this->showDropdown = false;
    }

    public function performSearch()
    {
        if (!empty($this->search)) {
            // Redirect ke halaman document index dengan parameter search
            return redirect()->route('documents.index', ['search' => $this->search]);
        }
    }

    public function selectResult($slug)
    {
        // Redirect ke halaman detail dokumen menggunakan slug
        $document = Document::where('slug', $slug)->first();
        if ($document) {
            return redirect()->route('documents.show', $document->slug);
        }
        // Fallback ke document index jika dokumen tidak ditemukan
        return redirect()->route('documents.index');
    }

    public function render()
    {
        return view('livewire.components.navbar-search', [
            'results' => $this->results,
        ]);
    }
}