<?php

namespace App\Livewire;

use App\Services\MovieApiService;
use Livewire\Component;

class SearchPage extends Component
{
    public string $keyword = '';
    public array $results = [];
    public int $page = 1;
    public bool $hasMore = false;
    public bool $searching = false;
    public int $total = 0;

    public function mount(): void
    {
        $q = request()->query('q');
        if($q && strlen($q) >= 2) {
            $this->keyword = $q;
            $this->doSearch();
        }
    }

    public function updatedKeyword(): void
    {
        $this->page = 1;
        $this->results = [];
        if (strlen($this->keyword) >= 2) {
            $this->doSearch();
        }
    }

    public function doSearch(MovieApiService $api = null): void
    {
        if (!$api) {
            $api = app(MovieApiService::class);
        }
        if (strlen($this->keyword) < 2) return;

        $result = $api->search($this->keyword, $this->page);
        $items = $result['data']['items'] ?? [];
        $this->results = array_merge($this->results, $items);
        $this->total = $result['data']['params']['pagination']['totalItems'] ?? 0;
        $totalPages = ceil($this->total / 24);
        $this->hasMore = $this->page < $totalPages;
    }

    public function loadMore(): void
    {
        $this->page++;
        $this->doSearch();
    }

    public function render()
    {
        return view('livewire.search-page')->layout('layouts.app');
    }
}
