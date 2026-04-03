<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class MovieApiService
{
    private string $baseUrl = 'https://ophim1.com';
    private int $cacheTtl = 3600; // 1 hour

    private function get(string $endpoint, array $params = []): array
    {
        $cacheKey = 'movie_api_' . md5($endpoint . serialize($params));

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($endpoint, $params) {
            $response = Http::timeout(10)->get($this->baseUrl . $endpoint, $params);
            if ($response->successful()) {
                return $response->json() ?? [];
            }
            return [];
        });
    }

    public function getHome(): array
    {
        return $this->get('/v1/api/home');
    }

    public function getList(string $slug, array $params = []): array
    {
        return $this->get("/v1/api/danh-sach/{$slug}", $params);
    }

    public function search(string $keyword, int $page = 1, int $limit = 24): array
    {
        return $this->get('/v1/api/tim-kiem', [
            'keyword' => $keyword,
            'page'    => $page,
            'limit'   => $limit,
        ]);
    }

    public function getCategories(): array
    {
        return $this->get('/v1/api/the-loai');
    }

    public function getByCategory(string $slug, array $params = []): array
    {
        return $this->get("/v1/api/the-loai/{$slug}", $params);
    }

    public function getCountries(): array
    {
        return $this->get('/v1/api/quoc-gia');
    }

    public function getByCountry(string $slug, array $params = []): array
    {
        return $this->get("/v1/api/quoc-gia/{$slug}", $params);
    }

    public function getYears(): array
    {
        return $this->get('/v1/api/nam-phat-hanh');
    }

    public function getByYear(string $year, array $params = []): array
    {
        return $this->get("/v1/api/nam-phat-hanh/{$year}", $params);
    }

    public function getMovie(string $slug): array
    {
        return $this->get("/v1/api/phim/{$slug}");
    }

    public function getMovieImages(string $slug): array
    {
        return $this->get("/v1/api/phim/{$slug}/images");
    }

    public function getMoviePeople(string $slug): array
    {
        return $this->get("/v1/api/phim/{$slug}/peoples");
    }

    public function getMovieKeywords(string $slug): array
    {
        return $this->get("/v1/api/phim/{$slug}/keywords");
    }
}
