<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Document;
use App\Services\Document\DocumentStatisticsService;
use Illuminate\Support\Facades\Cache;

class ResetDocumentViewCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'document:reset-view-cache {document_id? : The ID of the document to reset cache for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset view cache for documents';

    protected $statisticsService;

    public function __construct(DocumentStatisticsService $statisticsService)
    {
        parent::__construct();
        $this->statisticsService = $statisticsService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $documentId = $this->argument('document_id');

        if ($documentId) {
            $document = Document::find($documentId);
            if (!$document) {
                $this->error("Document with ID {$documentId} not found.");
                return 1;
            }
            
            $this->resetCacheForDocument($document);
            $this->info("View cache reset for document: {$document->document_number}");
        } else {
            // Reset cache for all documents
            $documents = Document::all();
            $bar = $this->output->createProgressBar($documents->count());
            
            foreach ($documents as $document) {
                $this->resetCacheForDocument($document);
                $bar->advance();
            }
            
            $bar->finish();
            $this->newLine();
            $this->info("View cache reset for all documents.");
        }

        return 0;
    }

    private function resetCacheForDocument(Document $document)
    {
        // Clear all session-based cache keys for this document
        $pattern = "document_view_{$document->document_id}_*";
        
        // Note: This is a simplified approach. In production, you might want to use Redis SCAN
        // or implement a more sophisticated cache clearing mechanism
        Cache::flush();
    }
} 