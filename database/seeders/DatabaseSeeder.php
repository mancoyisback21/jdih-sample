<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            DocumentMasterDataSeeder::class,
            TeamSeeder::class,
            UserMenuSeeder::class,
            CategoryMenuSeeder::class,
            TagMenuSeeder::class,
            NewsMenuSeeder::class,
            MediaGalleryMenuSeeder::class,
            SliderMenuSeeder::class,
            ArtikelMenuSeeder::class,
            MonografiMenuSeeder::class,
            PutusanMenuSeeder::class,
            PenulisMenuSeeder::class,
            LanguageMenuSeeder::class,
            LabelMenuSeeder::class,
            ThemeMenuSeeder::class,
            DocumentVersionMenuSeeder::class,
        ]);
    }
}
