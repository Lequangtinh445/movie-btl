<?php

namespace App\Livewire;

use App\Services\MovieApiService;
use Livewire\Component;

class MovieList extends Component
{
    public string $type = 'danh-sach'; // 'danh-sach', 'the-loai', 'quoc-gia'
    public string $slug = 'phim-moi';
    public string $title = 'Phim Mới';
    public array $movies = [];
    public array $filters = [];
    public string $sortField = 'modified.time';
    public string $sortType = 'desc';
    public string $categoryFilter = '';
    public string $countryFilter = '';
    public string $yearFilter = '';
    public int $page = 1;
    public bool $hasMore = true;
    public int $total = 0;

    public function mount(string $type, string $slug, string $title, MovieApiService $api): void
    {
        $this->type = $type;
        $this->slug = $slug;
        $this->title = $title;
        $this->loadMovies($api);
    }

    public function loadMovies(MovieApiService $api): void
    {
        $params = [
            'page'       => $this->page,
            'limit'      => 24,
            'sort_field' => $this->sortField,
            'sort_type'  => $this->sortType,
        ];
        if ($this->categoryFilter) $params['category'] = $this->categoryFilter;
        if ($this->countryFilter)  $params['country']  = $this->countryFilter;
        if ($this->yearFilter)     $params['year']     = $this->yearFilter;

        $result = match ($this->type) {
            'the-loai'  => $api->getByCategory($this->slug, $params),
            'quoc-gia'  => $api->getByCountry($this->slug, $params),
            'nam'       => $api->getByYear($this->slug, $params),
            default     => $api->getList($this->slug, $params),
        };

        $items = $result['data']['items'] ?? [];
        $this->movies = array_merge($this->movies, $items);
        $this->total = $result['data']['params']['pagination']['totalItems'] ?? 0;
        $totalPages = ceil($this->total / 24);
        $this->hasMore = $this->page < $totalPages;
    }

    public function applyFilters(MovieApiService $api): void
    {
        $this->page = 1;
        $this->movies = [];
        $this->loadMovies($api);
    }

    public function loadMore(MovieApiService $api): void
    {
        if ($this->hasMore) {
            $this->page++;
            $this->loadMovies($api);
        }
    }

    public function render()
    {
        return view('livewire.movie-list')->layout('layouts.app');
    }
}
