<?php

namespace App\Livewire\Pages\Putusan;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Putusan;
use App\Models\PutusanType;
use App\Models\Theme;
use App\Models\DocumentStatus;
use App\Models\Language;

class Index extends Component
{
    use WithPagination;
    
    public $search = '';
    public $selectedType = '';
    public $selectedTheme = '';
    public $selectedStatus = '';
    public $selectedLanguage = '';
    public $selectedYear = '';
    public $sortBy = 'tanggal_putusan';
    public $sortDirection = 'desc';
    public $perPage = 6; // Tambahkan properti perPage dengan default 6
    
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedType' => ['except' => ''],
        'selectedTheme' => ['except' => ''],
        'selectedStatus' => ['except' => ''],
        'selectedLanguage' => ['except' => ''],
        'selectedYear' => ['except' => ''],
        'sortBy' => ['except' => 'tanggal_putusan'],
        'sortDirection' => ['except' => 'desc']
    ];
    
    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function updatingSelectedType()
    {
        $this->resetPage();
    }
    
    public function updatingSelectedTheme()
    {
        $this->resetPage();
    }
    
    public function updatingSelectedStatus()
    {
        $this->resetPage();
    }
    
    public function updatingSelectedLanguage()
    {
        $this->resetPage();
    }
    
    // Tambahkan method untuk selectedYear
    public function updatingSelectedYear()
    {
        $this->resetPage();
    }
    
    public function clearFilters()
    {
        $this->search = '';
        $this->selectedType = '';
        $this->selectedTheme = '';
        $this->selectedStatus = '';
        $this->selectedLanguage = '';
        $this->selectedYear = ''; // Tambahkan reset untuk selectedYear
        $this->resetPage();
    }
    
    public function render()
    {
        $putusans = Putusan::query()
            ->where('publish', true)
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('judul', 'like', '%' . $this->search . '%')
                      ->orWhere('nomor_putusan', 'like', '%' . $this->search . '%')
                      ->orWhere('subject', 'like', '%' . $this->search . '%')
                      ->orWhere('deskripsi', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->selectedType, function($query) {
                $query->where('type_id', $this->selectedType);
            })
            ->when($this->selectedTheme, function($query) {
                $query->where('theme_id', $this->selectedTheme);
            })
            ->when($this->selectedStatus, function($query) {
                $query->where('status_id', $this->selectedStatus);
            })
            ->when($this->selectedLanguage, function($query) {
                $query->where('language_id', $this->selectedLanguage);
            })
            ->when($this->selectedYear, function($query) {
                $query->whereYear('tanggal_putusan', $this->selectedYear);
            })
            ->with(['type', 'theme', 'status', 'heading', 'language', 'penulis'])
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage); // Gunakan $this->perPage instead of 12
            
        $types = PutusanType::all();
        $themes = Theme::all();
        $statuses = DocumentStatus::all();
        $languages = Language::all();
        
        // Ambil tahun unik dari data putusan yang ada
        $availableYears = cache()->remember('putusan_years', now()->addHours(24), function () {
            return Putusan::where('publish', true)
                ->whereNotNull('tanggal_putusan')
                ->selectRaw('YEAR(tanggal_putusan) as year')
                ->distinct()
                ->orderBy('year', 'desc')
                ->pluck('year')
                ->toArray();
        });
        
        return view('livewire.pages.putusan.index', [
            'putusans' => $putusans,
            'types' => $types,
            'themes' => $themes,
            'statuses' => $statuses,
            'languages' => $languages,
            'availableYears' => $availableYears
        ]);
    }
}