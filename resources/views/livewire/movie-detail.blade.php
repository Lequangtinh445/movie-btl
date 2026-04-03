@php
    $domainCdn = 'https://img.ophim.live/uploads/movies/';
    $poster = !empty($movie['poster_url']) ? $domainCdn . $movie['poster_url'] : null;
    $thumb  = !empty($movie['thumb_url'])  ? $domainCdn . $movie['thumb_url']  : $poster;
    $title  = ($movie['name'] ?? 'Chi tiết phim') . ' | MovieTinh';
@endphp

@section('title', $title)

<div style="max-width:1300px;margin:0 auto;padding:32px 24px" class="fade-in">

    <!-- Breadcrumb -->
    <nav style="font-size:0.8rem;color:var(--text-muted);margin-bottom:24px;display:flex;gap:8px;align-items:center">
        <a href="{{ route('home') }}" style="color:var(--text-muted);text-decoration:none">Trang chủ</a>
        <span>›</span>
        <span style="color:var(--text-primary)">{{ $movie['name'] ?? '' }}</span>
    </nav>

    <div style="display:grid;grid-template-columns:260px 1fr;gap:32px;align-items:start">

        <!-- Poster -->
        <div style="position:sticky;top:80px">
            <div style="border-radius:var(--radius);overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.6)">
                <img src="{{ $thumb ?? 'https://via.placeholder.com/260x390/16161f/606075?text=No+Image' }}"
                     alt="{{ $movie['name'] ?? '' }}" style="width:100%;display:block"
                     onerror="this.src='https://via.placeholder.com/260x390/16161f/606075?text=MovieTinh'">
            </div>
            @if($currentEpisode)
                <a href="#player" class="btn-primary" style="width:100%;justify-content:center;margin-top:16px;display:flex">
                    ▶ Xem ngay
                </a>
            @endif
        </div>

        <!-- Info -->
        <div>
            <h1 style="font-size:clamp(1.4rem,3vw,2.2rem);font-weight:900;line-height:1.2;margin-bottom:6px">
                {{ $movie['name'] ?? '' }}
            </h1>
            @if(!empty($movie['origin_name']))
                <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:20px;font-style:italic">{{ $movie['origin_name'] }}</p>
            @endif

            <!-- Meta grid -->
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;margin-bottom:24px">
                @php
                $meta = [
                    'Trạng thái'  => $movie['episode_current'] ?? '',
                    'Số tập'      => $movie['episode_total'] ?? '',
                    'Chất lượng'  => $movie['quality'] ?? '',
                    'Ngôn ngữ'    => $movie['lang'] ?? '',
                    'Năm'         => $movie['year'] ?? '',
                    'Thời lượng'  => $movie['time'] ?? '',
                ];
                @endphp
                @foreach($meta as $k => $v)
                    @if($v)
                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:10px;padding:12px 16px">
                        <div style="font-size:0.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">{{ $k }}</div>
                        <div style="font-weight:600;font-size:0.9rem">{{ $v }}</div>
                    </div>
                    @endif
                @endforeach
            </div>

            <!-- Genres -->
            @if(!empty($movie['category']))
                <div style="margin-bottom:16px">
                    <span style="font-size:0.8rem;color:var(--text-muted);margin-right:8px">Thể loại:</span>
                    @foreach($movie['category'] as $cat)
                        <a href="{{ route('movies.category', $cat['slug']) }}" class="tag tag-red" style="margin-right:4px;margin-bottom:4px">{{ $cat['name'] }}</a>
                    @endforeach
                </div>
            @endif

            <!-- Countries -->
            @if(!empty($movie['country']))
                <div style="margin-bottom:16px">
                    <span style="font-size:0.8rem;color:var(--text-muted);margin-right:8px">Quốc gia:</span>
                    @foreach($movie['country'] as $c)
                        <a href="{{ route('movies.country', $c['slug']) }}" class="tag" style="margin-right:4px">{{ $c['name'] }}</a>
                    @endforeach
                </div>
            @endif

            <!-- Description -->
            @if(!empty($movie['content']))
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;margin-bottom:24px">
                    <h3 style="font-size:0.85rem;font-weight:700;margin-bottom:10px;color:var(--text-secondary);text-transform:uppercase;letter-spacing:0.5px">Nội dung phim</h3>
                    <p style="color:var(--text-secondary);font-size:0.9rem;line-height:1.7">{{ strip_tags($movie['content']) }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Player & Episodes -->
    @if($currentEpisode)
        <div id="player" style="margin-top:40px">
            <h2 class="section-title" style="margin-bottom:20px;font-size:1.1rem">
                Đang xem: {{ $currentEpisodeName }}
            </h2>
            <div class="player-wrap" style="margin-bottom:24px">
                <iframe
                    src="{{ $currentEpisode }}"
                    allowfullscreen
                    allow="autoplay; fullscreen"
                    scrolling="no">
                </iframe>
            </div>

            <!-- Episode list -->
            @foreach($episodes as $server)
                <div style="margin-bottom:20px">
                    <h3 style="font-size:0.85rem;color:var(--text-muted);margin-bottom:12px;text-transform:uppercase;letter-spacing:0.5px">
                        {{ $server['server_name'] ?? 'Server' }}
                    </h3>
                    <div class="ep-grid">
                        @foreach($server['server_data'] ?? [] as $ep)
                            <button
                                wire:click="playEpisode('{{ $ep['link_embed'] }}', '{{ $ep['name'] }}')"
                                class="ep-btn {{ $currentEpisode === $ep['link_embed'] ? 'active' : '' }}">
                                {{ $ep['name'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Related -->
    @if(!empty($relatedMovies))
        <div style="margin-top:48px">
            <div class="section-heading">
                <h2 class="section-title">Phim Liên Quan</h2>
            </div>
            <div class="movie-grid">
                @foreach(array_slice($relatedMovies, 0, 12) as $m)
                    @php $t = !empty($m['thumb_url']) ? $domainCdn . $m['thumb_url'] : 'https://via.placeholder.com/180x270/16161f/606075?text=No+Image'; @endphp
                    <a href="{{ route('movie.detail', $m['slug']) }}" class="movie-card">
                        <img src="{{ $t }}" alt="{{ $m['name'] }}" loading="lazy"
                             onerror="this.src='https://via.placeholder.com/180x270/16161f/606075?text=MovieTinh'">
                        @if(!empty($m['quality']))<span class="card-quality">{{ strtoupper($m['quality']) }}</span>@endif
                        <div class="card-overlay">
                            <div class="card-title">{{ $m['name'] }}</div>
                            <div class="card-meta"><span>{{ $m['year'] ?? '' }}</span></div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
