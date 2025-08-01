<?php

namespace App\Services\Document;

use App\Models\Document;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DocumentStatisticsService
{
    /**
     * Increment view count safely
     */
    public function incrementView(Document $document): void
    {
        try {
            $cacheKey = "document_view_{$document->document_id}_" . session()->getId();
            
            if (!Cache::has($cacheKey)) {
                DB::transaction(function () use ($document) {
                    $document->increment('view');
                });
                
                // Cache for 1 hour to prevent multiple increments from same session
                Cache::put($cacheKey, true, now()->addHour());
                
                Log::info("View count incremented for document {$document->document_id}");
            }
        } catch (\Exception $e) {
            Log::error("Failed to increment view count for document {$document->document_id}: " . $e->getMessage());
        }
    }

    /**
     * Increment download count safely
     */
    public function incrementDownload(Document $document): void
    {
        try {
            DB::transaction(function () use ($document) {
                $document->increment('download');
            });
            
            Log::info("Download count incremented for document {$document->document_id}");
        } catch (\Exception $e) {
            Log::error("Failed to increment download count for document {$document->document_id}: " . $e->getMessage());
        }
    }

    /**
     * Increment view count untuk PDF view (tanpa cache protection)
     */
    public function incrementPdfView(Document $document): void
    {
        try {
            DB::transaction(function () use ($document) {
                $document->increment('view');
            });
            
            Log::info("PDF view count incremented for document {$document->document_id}");
        } catch (\Exception $e) {
            Log::error("Failed to increment PDF view count for document {$document->document_id}: " . $e->getMessage());
        }
    }

    /**
     * Get current statistics for a document
     */
    public function getStatistics(Document $document): array
    {
        return [
            'view' => $document->view ?? 0,
            'download' => $document->download ?? 0,
        ];
    }

    /**
     * Reset view cache for testing purposes
     */
    public function resetViewCache(Document $document): void
    {
        $cacheKey = "document_view_{$document->document_id}_" . session()->getId();
        Cache::forget($cacheKey);
    }
}