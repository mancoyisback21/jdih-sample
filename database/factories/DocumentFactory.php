<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\DocumentStatus;
use App\Models\MainEntryHeading;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Document>
 */
class DocumentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Document::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'document_number' => fake()->unique()->regexify('[A-Z]{2,3}\/[0-9]{4}\/[0-9]{2}'),
            'document_year' => fake()->numberBetween(2020, 2024),
            'description' => fake()->paragraph(),
            'description2' => fake()->paragraphs(3, true),
            'issuance_date' => fake()->dateTimeBetween('-2 years', 'now'),
            'announcement_date' => fake()->dateTimeBetween('-2 years', 'now'),
            'type_id' => DocumentType::factory(),
            'status_id' => DocumentStatus::factory(),
            'heading_id' => MainEntryHeading::factory(),
            'tempat' => fake()->city(),
            'sumber' => fake()->company(),
            'thumbnail_url' => null,
            'preview_url' => null,
            'file_path' => 'documents/sample.pdf',
            'publish' => true,
            'language_id' => 1, // Assuming Indonesian language
            'slug' => fake()->unique()->slug(),
            'view' => fake()->numberBetween(0, 1000),
            'download' => fake()->numberBetween(0, 500),
            'penulis_id' => null,
        ];
    }

    /**
     * Indicate that the document is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'publish' => true,
        ]);
    }

    /**
     * Indicate that the document is unpublished.
     */
    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'publish' => false,
        ]);
    }

    /**
     * Indicate that the document has no statistics.
     */
    public function noStatistics(): static
    {
        return $this->state(fn (array $attributes) => [
            'view' => 0,
            'download' => 0,
        ]);
    }
} 