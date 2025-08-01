<?php

namespace App\Livewire\Pages\Putusan;

use Livewire\Component;
use App\Models\Putusan;
use App\Services\Putusan\PutusanStatisticsService;

class Shows extends Component   
{
    public Putusan $putusan;
    public $pdfUrl;
    public $showPdfModal = false;
    public $viewCount;
    public $downloadCount;

    protected $statisticsService;

    public function boot(PutusanStatisticsService $statisticsService)
    {
        $this->statisticsService = $statisticsService;
    }

    public function mount($slug)
    {
        $this->putusan = Putusan::where('slug', $slug)
            ->where('publish', true)
            ->with(['type', 'theme', 'status', 'heading', 'language', 'penulis'])
            ->firstOrFail();
            
        $this->viewCount = $this->putusan->view ?? 0;
        $this->downloadCount = $this->putusan->download ?? 0;
        
        // Increment view count saat halaman dimuat
        $this->incrementViewCount();
    }

    /**
     * Tambah view count (dipanggil dari mount atau modal)
     */
    public function incrementViewCount()
    {
        $this->statisticsService->incrementView($this->putusan);
        $this->viewCount = $this->putusan->fresh()->view;
    }

    /**
     * Tambah download count
     */
    public function incrementDownloadCount()
    {
        $this->statisticsService->incrementDownload($this->putusan);
        $this->downloadCount = $this->putusan->fresh()->download;
    }

    /**
     * Buka modal PDF dan hitung view
     */
    public function openPdfModal()
    {
        if ($this->putusan->attachment_pdf) {
            $this->pdfUrl = $this->putusan->attachment_pdf;
            $this->showPdfModal = true;
        }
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
        if ($this->putusan->attachment_pdf) {
            $this->incrementDownloadCount();
            // Trigger download di browser lewat JS
            $this->dispatch('triggerDownload', url: asset($this->putusan->attachment_pdf));
        }
    }

    /**
     * Buka PDF di tab baru dan hitung view
     */
    public function openPdfInNewTab()
    {
        if ($this->putusan->attachment_pdf) {
            $this->statisticsService->incrementPdfView($this->putusan);
            $this->viewCount = $this->putusan->fresh()->view;
            
            // Trigger pembukaan PDF di tab baru lewat JavaScript
            $this->dispatch('openPdfNewTab', url: asset($this->putusan->attachment_pdf));
        }
    }

    public function getFormattedDescriptionProperty()
    {
        // return preg_replace_callback(
        //     '/<a\s+[^>]*href=["\']([^"\']*)["\''][^>]*>/i',
        //     function ($matches) {
        //         // Tambahkan target="_blank" jika belum ada
        //         if (strpos($matches[0], 'target=') === false) {
        //             return str_replace('<a', '<a target="_blank" rel="noopener noreferrer"', $matches[0]);
        //         }
        //         return $matches[0];
        //     },
        //     $this->putusan->deskripsi
        // );
    }

    public function render()
    {
        return view('livewire.pages.putusan.shows');
    }

}
    
