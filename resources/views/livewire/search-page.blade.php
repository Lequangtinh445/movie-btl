<div style="max-width:1300px;margin:0 auto;padding:48px 24px" class="fade-in">
    <div style="margin-bottom:36px;text-align:center">
        <h1 style="font-size:1.8rem;font-weight:900;margin-bottom:16px">🔍 Tìm kiếm phim</h1>
        <div style="position:relative;max-width:600px;margin:0 auto">
            <svg style="position:absolute;left:18px;top:50%;transform:translateY(-50%);color:var(--text-muted);width:20px;height:20px" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
                wire:model.live.debounce.400ms="keyword"
                type="text"
                placeholder="Nhập tên phim, diễn viên..."
                class="search-input"
                style="padding-left:52px"
                autofocus
            >
        </div>
        @if($total > 0)
            <p style="color:var(--text-muted);font-size:0.85rem;margin-top:12px">
                Tìm thấy <strong style="color:var(--accent)">{{ number_format($total) }}</strong> kết quả cho "<strong>{{ $keyword }}</strong>"
            </p>
        @endif
    </div>

    @if(strlen($keyword) >= 2)
        @if(empty($results))
            <div wire:loading wire:target="keyword" style="text-align:center;padding:60px 0;color:var(--text-muted)">
                <div class="spinner" style="width:32px;height:32px;margin:0 auto 16px"></div>
                <p>Đang tìm kiếm...</p>
            </div>
            <div wire:loading.remove style="text-align:center;padding:60px 0;color:var(--text-muted)">
                <p style="font-size:3rem;margin-bottom:12px">😕</p>
                <p>Không tìm thấy phim phù hợp</p>
            </div>
        @else
            <div wire:loading.remove>
                <div class="movie-grid">
                    @foreach($results as $movie)
                        @php
                            $thumb = !empty($movie['thumb_url'])
                                ? 'https://img.ophim.live/uploads/movies/' . $movie['thumb_url']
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
                    @endforeach
                </div>

                @if($hasMore)
                    <button wire:click="loadMore" class="load-more-btn">
                        <span wire:loading.remove wire:target="loadMore">Xem thêm kết quả</span>
                        <span wire:loading wire:target="loadMore"><span class="spinner"></span> Đang tải...</span>
                    </button>
                @endif
            </div>
        @endif
    @else
        <div style="text-align:center;padding:60px 0;color:var(--text-muted)">
            <p style="font-size:3rem;margin-bottom:12px">🎬</p>
            <p>Nhập ít nhất 2 ký tự để tìm kiếm</p>
        </div>
    @endif
</div>
