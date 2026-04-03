@php
    $domainCdn = 'https://img.ophim.live/uploads/movies/';
@endphp

<div style="max-width:1300px;margin:0 auto;padding:40px 24px" class="fade-in">
    <div class="section-heading">
        <h1 class="section-title">{{ $title }}</h1>
        <span style="font-size:0.85rem;color:var(--text-muted)">{{ number_format($total) }} phim</span>
    </div>

    <div class="movie-grid">
        @forelse($movies as $movie)
            @php
                $thumb = !empty($movie['thumb_url'])
                    ? $domainCdn . $movie['thumb_url']
                    : 'https://via.placeholder.com/180x270/16161f/606075?text=No+Image';
            @endphp
            <a href="{{ route('movie.detail', $movie['slug']) }}" class="movie-card">
                <img src="{{ $thumb }}" alt="{{ $movie['name'] }}" loading="lazy"
                     onerror="this.src='https://via.placeholder.com/180x270/16161f/606075?text=MovieTinh'">
                @if(!empty($movie['quality']))<span class="card-quality">{{ strtoupper($movie['quality']) }}</span>@endif
                @if(!empty($movie['episode_current']))<span class="card-badge">{{ $movie['episode_current'] }}</span>@endif
                <div class="card-overlay">
                    <div class="card-title">{{ $movie['name'] }}</div>
                    <div class="card-meta">
                        <span>{{ $movie['year'] ?? '' }}</span>
                        @if(!empty($movie['lang']))<span>• {{ $movie['lang'] }}</span>@endif
                    </div>
                </div>
            </a>
        @empty
            <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted)">
                <p style="font-size:3rem;margin-bottom:12px">🎬</p>
                <p>Không có phim nào</p>
            </div>
        @endforelse
    </div>

    @if($hasMore)
        <button wire:click="loadMore" class="load-more-btn">
            <span wire:loading.remove wire:target="loadMore">Xem thêm</span>
            <span wire:loading wire:target="loadMore"><span class="spinner"></span> Đang tải...</span>
        </button>
    @endif
</div>
