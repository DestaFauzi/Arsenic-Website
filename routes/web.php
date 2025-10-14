<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return view('home.index');
});

// Pages
Route::get('/blog', function () {
    return view('blog.index');
});

Route::get('/tentang', function () {
    return view('about.index');
});

// Auth preview pages (static views)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Serve hero image from storage without requiring storage:link
Route::get('/assets/home-image', function () {
    $path = storage_path('app/public/image/home/home.png');
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
})->name('home.image');

// Serve logo from storage with common filename fallbacks
Route::get('/assets/logo', function () {
    $base = storage_path('app/public/image');
    $candidates = ['logo.png', 'logo.svg', 'logo.jpg', 'logo.jpeg'];
    foreach ($candidates as $file) {
        $path = $base . DIRECTORY_SEPARATOR . $file;
        if (file_exists($path)) {
            return response()->file($path);
        }
    }
    abort(404);
})->name('assets.logo');

// Logo khusus: header dan footer
Route::get('/assets/logo-header', function () {
    $path = storage_path('app/public/image/home/logo-only-color.png');
    if (!file_exists($path)) abort(404);
    return response()->file($path);
})->name('assets.logo.header');

Route::get('/assets/logo-footer', function () {
    $path = storage_path('app/public/image/home/logo-white.png');
    if (!file_exists($path)) abort(404);
    return response()->file($path);
})->name('assets.logo.footer');
