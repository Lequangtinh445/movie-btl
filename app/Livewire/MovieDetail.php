<?php

namespace App\Livewire;

use App\Services\MovieApiService;
use Livewire\Component;

class MovieDetail extends Component
{
    public string $slug;
    public array $movie = [];
    public array $episodes = [];
    public array $relatedMovies = [];
    public ?string $currentEpisode = null;
    public ?string $currentEpisodeName = null;

    public function mount(string $slug, MovieApiService $api): void
    {
        $this->slug = $slug;
        $result = $api->getMovie($slug);
        $this->movie = $result['data']['item'] ?? [];
        $this->episodes = $result['data']['item']['episodes'] ?? [];

        // Auto-select first episode
        if (!empty($this->episodes[0]['server_data'][0]['link_embed'])) {
            $this->currentEpisode = $this->episodes[0]['server_data'][0]['link_embed'];
            $this->currentEpisodeName = $this->episodes[0]['server_data'][0]['name'] ?? 'Tập 1';
        }

        // Load related movies by category
        if (!empty($this->movie['category'])) {
            $catSlug = $this->movie['category'][0]['slug'] ?? null;
            if ($catSlug) {
                $related = $api->getByCategory($catSlug, ['limit' => 12]);
                $this->relatedMovies = $related['data']['items'] ?? [];
            }
        }
    }

    public function playEpisode(string $link, string $name): void
    {
        $this->currentEpisode = $link;
        $this->currentEpisodeName = $name;
    }

    public function render()
    {
        return view('livewire.movie-detail')->layout('layouts.app');
    }
}
