<div>
@php
    $domainCdn = 'https://img.ophim.live/uploads/movies/';
    $items = $homeData['data']['items'] ?? [];
    $hero = $items[0] ?? null;
@endphp

<!-- Hero -->
@if($hero)
<div class="hero">
    <div class="hero-bg" style="@if(!empty($hero['poster_url'])) background-image: url('{{ $domainCdn . $hero['poster_url'] }}'); background-size: cover; background-position: center; @endif"></div>
    <div class="hero-content fade-in">
        <div class="hero-badge">
            <svg width="10" height="10" viewBox="0 0 10 10" fill="currentColor"><circle cx="5" cy="5" r="5"/></svg>
            Đang Hot
        </div>
        <h1 class="hero-title">{{ $hero['name'] ?? '' }}</h1>
        <p class="hero-desc">{{ Str::limit(strip_tags($hero['content'] ?? ''), 180) }}</p>
        <div class="hero-actions">
            <a href="{{ route('movie.detail', $hero['slug'] ?? '') }}" class="btn-primary">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                Xem ngay
            </a>
            <a href="{{ route('movie.detail', $hero['slug'] ?? '') }}" class="btn-secondary">Chi tiết</a>
        </div>
    </div>
</div>
@endif

<!-- Tabs & Movie List -->
<div class="section">
    <div class="section-heading">
        <h2 class="section-title">Danh Sách Phim</h2>
    </div>

    <div class="tabs">
        @php
        $types = [
            'phim-moi'        => 'Phim Mới',
            'phim-bo'         => 'Phim Bộ',
            'phim-le'         => 'Phim Lẻ',
            'phim-chieu-rap'  => 'Chiếu Rạp',
            'hoat-hinh'       => 'Hoạt Hình',
            'phim-vietsub'    => 'Vietsub',
            'phim-thuyet-minh'=> 'Thuyết Minh',
        ];
        @endphp
        @foreach($types as $slug => $label)
            <button
                wire:click="changeType('{{ $slug }}')"
                class="tab-btn {{ $selectedSlug === $slug ? 'active' : '' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div class="movie-grid" wire:loading.class="opacity-50">
        @foreach($listMovies as $movie)
            @php
                $thumb = !empty($movie['thumb_url']) ? $domainCdn . $movie['thumb_url'] : 'https://via.placeholder.com/180x270/16161f/606075?text=No+Image';
            @endphp
            <a href="{{ route('movie.detail', $movie['slug']) }}" class="movie-card fade-in">
                <img
                    src="{{ $thumb }}"
                    alt="{{ $movie['name'] }}"
                    loading="lazy"
                    onerror="this.src='https://via.placeholder.com/180x270/16161f/606075?text=MovieTinh'"
                >
                @if(!empty($movie['episode_current']))
                    <span class="card-badge">{{ $movie['episode_current'] }}</span>
                @endif
                @if(!empty($movie['quality']))
                    <span class="card-quality">{{ strtoupper($movie['quality']) }}</span>
                @endif
                <div class="card-overlay">
                    <div class="card-title">{{ $movie['name'] }}</div>
                    <div class="card-meta">
                        <span>{{ $movie['year'] ?? '' }}</span>
                        @if(!empty($movie['lang']))
                            <span>• {{ $movie['lang'] }}</span>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    @if($hasMore)
        <button wire:click="loadMore" class="load-more-btn">
            <span wire:loading.remove wire:target="loadMore">Xem thêm</span>
            <span wire:loading wire:target="loadMore"><span class="spinner"></span> Đang tải...</span>
        </button>
    @endif
</div>
</div>
