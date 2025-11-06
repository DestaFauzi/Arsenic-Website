<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\BlogSettingsController;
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

// Auth pages and actions
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected area
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard')->middleware('permission:dashboard.view');

    // CRUD Roles
    Route::resource('roles', RoleController::class)->middleware([
        'permission:roles.index'
    ]);

    // CRUD Users
    Route::resource('users', UserController::class)->middleware([
        'permission:users.index'
    ]);

    // Permissions management
    Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index')->middleware('permission:permissions.manage');
    Route::post('permissions/assign', [PermissionController::class, 'assign'])->name('permissions.assign')->middleware('permission:permissions.manage');

    // Blog settings management
    Route::get('blog/settings', [BlogSettingsController::class, 'edit'])->name('blog.settings.edit')->middleware('permission:blog.settings');
    Route::post('blog/settings', [BlogSettingsController::class, 'update'])->name('blog.settings.update')->middleware('permission:blog.settings');
});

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
