<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Document;
use App\Services\Document\DocumentStatisticsService;
use Illuminate\Support\Facades\Cache;
use App\Models\Putusan;

class TrackDocumentViews
{
    protected $statisticsService;

    public function __construct(DocumentStatisticsService $statisticsService)
    {
        $this->statisticsService = $statisticsService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only track views for document show pages
        if ($request->routeIs('documents.show') && $request->route('document')) {
            $document = $request->route('document');
            
            if ($document instanceof Document) {
                $this->statisticsService->incrementView($document);
            }
        }

        return $response;
    }
    
} 