<?php

namespace App\Livewire\Pages\Document;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\DocumentStatus;
use App\Models\MainEntryHeading;
use App\Models\Theme;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedType = '';
    public $selectedStatus = '';
    public $selectedHeading = '';
    public $selectedTheme = '';
    public $selectedYear = '';
    public $sortBy = 'announcement_date';
    public $sortDirection = 'desc';
    public $perPage = 6; // Default 6 items per page
    
    protected $paginationTheme = 'tailwind';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedType' => ['except' => ''],
        'selectedStatus' => ['except' => ''],
        'selectedHeading' => ['except' => ''],
        'selectedTheme' => ['except' => ''],
        'selectedYear' => ['except' => ''],
        'sortBy' => ['except' => 'announcement_date'],
        'sortDirection' => ['except' => 'desc'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedType()
    {
        $this->resetPage();
    }

    public function updatingSelectedStatus()
    {
        $this->resetPage();
    }

    public function updatingSelectedHeading()
    {
        $this->resetPage();
    }

    public function updatingSelectedTheme()
    {
        $this->resetPage();
    }

    public function updatingSelectedYear()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->selectedType = '';
        $this->selectedStatus = '';
        $this->selectedHeading = '';
        $this->selectedTheme = '';
        $this->selectedYear = '';
        $this->resetPage();
    }

    public function render()
    {
        $query = Document::query()
            ->with(['documentType', 'documentStatus', 'mainEntryHeading', 'themes'])
            ->where('publish', true) // Only show published documents
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('document_number', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->selectedType, function($query) {
                $query->where('type_id', $this->selectedType);
            })
            ->when($this->selectedStatus, function($query) {
                $query->where('status_id', $this->selectedStatus);
            })
            ->when($this->selectedHeading, function($query) {
                $query->where('heading_id', $this->selectedHeading);
            })
            ->when($this->selectedTheme, function($query) {
                $query->whereHas('themes', function($q) {
                    $q->where('themes.theme_id', $this->selectedTheme);
                });
            })
            ->when($this->selectedYear, function($query) {
                $query->whereYear('announcement_date', $this->selectedYear);
            })
            ->orderBy($this->sortBy, $this->sortDirection);

        $documents = $query->paginate($this->perPage);

        // Cache data statis untuk 24 jam
        $documentTypes = cache()->remember('document_types', now()->addHours(24), function () {
            return DocumentType::all();
        });

        $documentStatuses = cache()->remember('document_statuses', now()->addHours(24), function () {
            return DocumentStatus::all();
        });

        $mainEntryHeadings = cache()->remember('main_entry_headings', now()->addHours(24), function () {
            return MainEntryHeading::all();
        });

        $themes = cache()->remember('themes', now()->addHours(24), function () {
            return Theme::all();
        });

        // Ambil tahun unik dari data document yang ada
        $availableYears = cache()->remember('document_years', now()->addHours(24), function () {
            return Document::where('publish', true)
                ->whereNotNull('announcement_date')
                ->selectRaw('YEAR(announcement_date) as year')
                ->distinct()
                ->orderBy('year', 'desc')
                ->pluck('year')
                ->toArray();
        });

        // Statistik global (tidak terpengaruh filter)
        $totalDocuments = cache()->remember('total_documents_count', now()->addHours(24), function () {
            return Document::where('publish', true)->count();
        });

        return view('livewire.pages.document.index', [
            'documents' => $documents,
            'documentTypes' => $documentTypes,
            'documentStatuses' => $documentStatuses,
            'mainEntryHeadings' => $mainEntryHeadings,
            'themes' => $themes,
            'availableYears' => $availableYears,
            'totalDocuments' => $totalDocuments,
            'availableYears' => $availableYears,
        ]);
    }
}