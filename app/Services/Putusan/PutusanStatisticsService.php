<?php

namespace App\Services\Putusan;

use App\Models\Putusan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PutusanStatisticsService
{
    /**
     * Increment view count safely
     */
    public function incrementView(Putusan $putusan): void
    {
        try {
            $cacheKey = "putusan_view_{$putusan->id}_" . session()->getId();
            
            if (!Cache::has($cacheKey)) {
                DB::transaction(function () use ($putusan) {
                    $putusan->increment('view');
                });
                
                // Cache for 1 hour to prevent multiple increments from same session
                Cache::put($cacheKey, true, now()->addHour());
                
                Log::info("View count incremented for putusan {$putusan->id}");
            }
        } catch (\Exception $e) {
            Log::error("Failed to increment view count for putusan {$putusan->id}: " . $e->getMessage());
        }
    }

    /**
     * Increment download count safely
     */
    public function incrementDownload(Putusan $putusan): void
    {
        try {
            DB::transaction(function () use ($putusan) {
                $putusan->increment('download');
            });
            
            Log::info("Download count incremented for putusan {$putusan->id}");
        } catch (\Exception $e) {
            Log::error("Failed to increment download count for putusan {$putusan->id}: " . $e->getMessage());
        }
    }

    /**
     * Increment view count untuk PDF view (tanpa cache protection)
     */
    public function incrementPdfView(Putusan $putusan): void
    {
        try {
            DB::transaction(function () use ($putusan) {
                $putusan->increment('view');
            });
            
            Log::info("PDF view count incremented for putusan {$putusan->id}");
        } catch (\Exception $e) {
            Log::error("Failed to increment PDF view count for putusan {$putusan->id}: " . $e->getMessage());
        }
    }

    /**
     * Get current statistics for a putusan
     */
    public function getStatistics(Putusan $putusan): array
    {
        return [
            'view' => $putusan->view ?? 0,
            'download' => $putusan->download ?? 0,
        ];
    }

    /**
     * Reset view cache for testing purposes
     */
    public function resetViewCache(Putusan $putusan): void
    {
        $cacheKey = "putusan_view_{$putusan->id}_" . session()->getId();
        Cache::forget($cacheKey);
    }
}