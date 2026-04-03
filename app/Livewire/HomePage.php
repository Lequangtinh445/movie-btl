<?php

namespace App\Livewire;

use App\Services\MovieApiService;
use Livewire\Component;

class HomePage extends Component
{
    public array $homeData = [];
    public array $latestMovies = [];
    public array $categories = [];
    public string $selectedSlug = 'phim-moi';
    public array $listMovies = [];
    public int $page = 1;
    public bool $hasMore = true;
    public bool $loading = false;

    public function mount(MovieApiService $api): void
    {
        $this->homeData = $api->getHome();
        $this->categories = $api->getCategories()['data']['items'] ?? [];
        $this->loadList($api);
    }

    public function loadList(MovieApiService $api): void
    {
        $result = $api->getList($this->selectedSlug, ['page' => $this->page, 'limit' => 24]);
        $items = $result['data']['items'] ?? [];
        $this->listMovies = array_merge($this->listMovies, $items);
        $params = $result['data']['params'] ?? [];
        $totalPages = ceil(($params['pagination']['totalItems'] ?? 0) / 24);
        $this->hasMore = $this->page < $totalPages;
    }

    public function changeType(string $slug, MovieApiService $api): void
    {
        $this->selectedSlug = $slug;
        $this->page = 1;
        $this->listMovies = [];
        $this->hasMore = true;
        $this->loadList($api);
    }

    public function loadMore(MovieApiService $api): void
    {
        if ($this->hasMore) {
            $this->page++;
            $this->loadList($api);
        }
    }

    public function render()
    {
        return view('livewire.home-page')->layout('layouts.app');
    }
}
