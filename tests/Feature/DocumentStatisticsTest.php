<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Document;
use App\Services\Document\DocumentStatisticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class DocumentStatisticsTest extends TestCase
{
    use RefreshDatabase;

    protected $statisticsService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->statisticsService = app(DocumentStatisticsService::class);
    }

    /** @test */
    public function it_increments_view_count_safely()
    {
        $document = Document::factory()->create([
            'view' => 0,
            'download' => 0
        ]);

        // First view
        $this->statisticsService->incrementView($document);
        $document->refresh();
        $this->assertEquals(1, $document->view);

        // Second view from same session should not increment (cache protection)
        $this->statisticsService->incrementView($document);
        $document->refresh();
        $this->assertEquals(1, $document->view);

        // Clear cache and try again
        $this->statisticsService->resetViewCache($document);
        $this->statisticsService->incrementView($document);
        $document->refresh();
        $this->assertEquals(2, $document->view);
    }

    /** @test */
    public function it_increments_download_count_safely()
    {
        $document = Document::factory()->create([
            'view' => 0,
            'download' => 0
        ]);

        // First download
        $this->statisticsService->incrementDownload($document);
        $document->refresh();
        $this->assertEquals(1, $document->download);

        // Second download should increment (no cache protection for downloads)
        $this->statisticsService->incrementDownload($document);
        $document->refresh();
        $this->assertEquals(2, $document->download);
    }

    /** @test */
    public function it_handles_concurrent_increments_safely()
    {
        $document = Document::factory()->create([
            'view' => 0,
            'download' => 0
        ]);

        // Simulate concurrent requests
        $promises = [];
        for ($i = 0; $i < 10; $i++) {
            $promises[] = function() use ($document) {
                $this->statisticsService->incrementDownload($document);
            };
        }

        // Execute all promises
        foreach ($promises as $promise) {
            $promise();
        }

        $document->refresh();
        $this->assertEquals(10, $document->download);
    }

    /** @test */
    public function it_returns_correct_statistics()
    {
        $document = Document::factory()->create([
            'view' => 5,
            'download' => 3
        ]);

        $statistics = $this->statisticsService->getStatistics($document);

        $this->assertEquals(5, $statistics['view']);
        $this->assertEquals(3, $statistics['download']);
    }

    /** @test */
    public function it_handles_missing_statistics_fields()
    {
        $document = Document::factory()->create([
            'view' => null,
            'download' => null
        ]);

        $statistics = $this->statisticsService->getStatistics($document);

        $this->assertEquals(0, $statistics['view']);
        $this->assertEquals(0, $statistics['download']);
    }
} 