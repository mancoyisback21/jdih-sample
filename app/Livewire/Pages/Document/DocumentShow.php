<?php

namespace App\Livewire\Pages\Document;

use App\Models\Document;
use App\Services\Document\DocumentStatisticsService;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DocumentShow extends Component
{
    public Document $document;
    public $pdfUrl;
    public $showPdfModal = false;
    public $viewCount;
    public $downloadCount;

    protected $statisticsService;

    public function boot(DocumentStatisticsService $statisticsService)
    {
        $this->statisticsService = $statisticsService;
    }

    public function mount($slug)
    {
        $this->document = Document::where('slug', $slug)->firstOrFail();
        $this->viewCount = $this->document->view ?? 0;
        $this->downloadCount = $this->document->download ?? 0;
    }

    /**
     * Tambah view count (dipanggil dari mount atau modal)
     */
    public function incrementViewCount()
    {
        $this->statisticsService->incrementView($this->document);
        $this->viewCount = $this->document->fresh()->view;
    }

    /**
     * Tambah download count
     */
    public function incrementDownloadCount()
    {
        $this->statisticsService->incrementDownload($this->document);
        $this->downloadCount = $this->document->fresh()->download;
    }

    /**
     * Buka modal PDF dan hitung view
     */
    public function openPdfModal()
    {
        // Hapus increment karena sudah dihitung saat page load
        // $this->incrementViewCount();
        $this->pdfUrl = $this->document->file_path;
        $this->showPdfModal = true;
    }

    public function closePdfModal()
    {
        $this->showPdfModal = false;
        $this->pdfUrl = '';
    }

    /**
     * Unduh dokumen dan hitung download
     */
    public function downloadDocument()
    {
        $this->incrementDownloadCount();

        // Trigger download di browser lewat JS
        $this->dispatch('triggerDownload', url: asset($this->document->file_path));
    }

    /**
     * Buka PDF di tab baru dan hitung view
     */
    public function openPdfInNewTab()
    {
        $this->statisticsService->incrementPdfView($this->document);
        $this->viewCount = $this->document->fresh()->view;
        
        // Trigger pembukaan PDF di tab baru lewat JavaScript
        $this->dispatch('openPdfNewTab', url: asset($this->document->file_path));
    }

    public function getFormattedDescriptionProperty()
{
    return preg_replace_callback(
        '/<a\s+[^>]*href=["\'](.*?)["\'][^>]*>/i',
        function ($matches) {
            // Tambahkan target="_blank" jika belum ada
            if (strpos($matches[0], 'target=') === false) {
                return str_replace('<a', '<a target="_blank" rel="noopener noreferrer"', $matches[0]);
            }
            return $matches[0];
        },
        $this->document->description
    );
}

    public function render()
    {
        return view('livewire.pages.document.show');
    }
}
