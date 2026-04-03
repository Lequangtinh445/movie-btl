<?php

use App\Livewire\HomePage;
use App\Livewire\MovieDetail;
use App\Livewire\SearchPage;
use Illuminate\Support\Facades\Route;

// ============================
// PUBLIC ROUTES (khách hàng)
// ============================
Route::get('/', HomePage::class)->name('home');
Route::get('/tim-kiem', SearchPage::class)->name('search');
Route::get('/phim/{slug}', MovieDetail::class)->name('movie.detail');

// Danh sách phim (phim-moi, phim-bo, phim-le, v.v.)
Route::get('/danh-sach/{slug}', function (string $slug) {
    $titles = [
        'phim-moi'           => 'Phim Mới',
        'phim-bo'            => 'Phim Bộ',
        'phim-le'            => 'Phim Lẻ',
        'tv-shows'           => 'TV Shows',
        'hoat-hinh'          => 'Hoạt Hình',
        'phim-vietsub'       => 'Phim Vietsub',
        'phim-thuyet-minh'   => 'Phim Thuyết Minh',
        'phim-long-tien'     => 'Phim Lồng Tiếng',
        'phim-bo-dang-chieu' => 'Phim Bộ Đang Chiếu',
        'phim-bo-hoan-thanh' => 'Phim Bộ Hoàn Thành',
        'phim-sap-chieu'     => 'Phim Sắp Chiếu',
        'phim-chieu-rap'     => 'Phim Chiếu Rạp',
    ];
    return \Livewire\Livewire::mount(
        \App\Livewire\MovieList::class,
        ['type' => 'danh-sach', 'slug' => $slug, 'title' => $titles[$slug] ?? ucfirst($slug)]
    );
})->name('movies.list');

// Thể loại
Route::get('/the-loai/{slug}', function (string $slug) {
    // Fetch name from API
    $api = app(\App\Services\MovieApiService::class);
    $cats = $api->getCategories();
    $found = collect($cats['data']['items'] ?? [])->firstWhere('slug', $slug);
    $title = 'Thể loại: ' . ($found['name'] ?? ucfirst($slug));
    return \Livewire\Livewire::mount(
        \App\Livewire\MovieList::class,
        ['type' => 'the-loai', 'slug' => $slug, 'title' => $title]
    );
})->name('movies.category');

// Quốc gia
Route::get('/quoc-gia/{slug}', function (string $slug) {
    $api = app(\App\Services\MovieApiService::class);
    $countries = $api->getCountries();
    $found = collect($countries['data']['items'] ?? [])->firstWhere('slug', $slug);
    $title = 'Quốc gia: ' . ($found['name'] ?? ucfirst($slug));
    return \Livewire\Livewire::mount(
        \App\Livewire\MovieList::class,
        ['type' => 'quoc-gia', 'slug' => $slug, 'title' => $title]
    );
})->name('movies.country');

// Năm phát hành
Route::get('/nam/{year}', function (string $year) {
    return \Livewire\Livewire::mount(
        \App\Livewire\MovieList::class,
        ['type' => 'nam', 'slug' => $year, 'title' => "Phim năm {$year}"]
    );
})->name('movies.year');
