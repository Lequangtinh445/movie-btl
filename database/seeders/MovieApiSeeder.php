<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Movie;
use App\Models\Year;
use App\Services\MovieApiService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class MovieApiSeeder extends Seeder
{
    public function run(): void
    {
        /** @var MovieApiService $api */
        $api = app(MovieApiService::class);

        $this->seedCategories($api);
        $this->seedYears($api);
        $this->seedMovies($api);
    }

    private function seedCategories(MovieApiService $api): void
    {
        $items = $api->getCategories()['data']['items'] ?? [];

        foreach ($items as $item) {
            $slug = trim((string) ($item['slug'] ?? ''));
            $name = trim((string) ($item['name'] ?? ''));

            if ($slug === '' || $name === '') {
                continue;
            }

            Category::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }

        $this->command?->info('Seeded categories from OPhim API.');
    }

    private function seedYears(MovieApiService $api): void
    {
        $items = $api->getYears()['data']['items'] ?? [];

        foreach ($items as $item) {
            $value = Arr::get($item, 'name', Arr::get($item, 'year'));
            $year = (int) $value;

            if ($year <= 0) {
                continue;
            }

            Year::query()->updateOrCreate(
                ['name' => $year],
                ['name' => $year]
            );
        }

        $this->command?->info('Seeded years from OPhim API.');
    }

    private function seedMovies(MovieApiService $api): void
    {
        $pages = max(1, (int) env('MOVIE_SEED_PAGES', 3));
        $limit = max(1, (int) env('MOVIE_SEED_LIMIT', 24));
        $slugs = array_values(array_filter(array_map(
            static fn (string $slug) => trim($slug),
            explode(',', (string) env('MOVIE_SEED_LISTS', 'phim-moi,phim-bo,phim-le,tv-shows,hoat-hinh'))
        )));

        $seeded = 0;

        foreach ($slugs as $slug) {
            for ($page = 1; $page <= $pages; $page++) {
                $result = $api->getList($slug, ['page' => $page, 'limit' => $limit]);
                $items = $result['data']['items'] ?? [];

                if (empty($items)) {
                    break;
                }

                foreach ($items as $item) {
                    $ophimId = (string) ($item['_id'] ?? $item['id'] ?? $item['slug'] ?? '');
                    $movieSlug = (string) ($item['slug'] ?? '');
                    $name = trim((string) ($item['name'] ?? ''));

                    if ($ophimId === '' || $movieSlug === '' || $name === '') {
                        continue;
                    }

                    Movie::query()->updateOrCreate(
                        ['ophim_id' => $ophimId],
                        [
                            'name' => $name,
                            'slug' => $movieSlug,
                            'origin_name' => (string) ($item['origin_name'] ?? ''),
                            'thumb_url' => (string) ($item['thumb_url'] ?? ''),
                            'poster_url' => (string) ($item['poster_url'] ?? ''),
                            'year' => (int) ($item['year'] ?? 0),
                            'is_featured' => false,
                            'content' => (string) ($item['content'] ?? ''),
                        ]
                    );

                    $seeded++;
                }
            }
        }

        $this->command?->info("Seeded/updated {$seeded} movies from OPhim API.");
    }
}

