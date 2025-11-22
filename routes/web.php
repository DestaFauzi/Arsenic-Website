<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\BlogSettingsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\EditorUploadController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Storage;
use App\Models\BlogSetting;

Route::get('/', function () {
    $blogSettings = BlogSetting::first();
    $services = \App\Models\Service::where('is_active', true)->orderBy('order')->orderBy('name')->get();
    return view('home.index', [
        'blogSettings' => $blogSettings,
        'services' => $services,
    ]);
});

// Pages (public blog)
Route::get('/blog', [BlogController::class, 'publicIndex'])->name('blog.public.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.public.show');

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

    // Blog CRUD (admin)
    Route::get('blogs', [BlogController::class, 'index'])->name('blogs.index')->middleware('permission:blog.index');
    Route::get('blogs/create', [BlogController::class, 'create'])->name('blogs.create')->middleware('permission:blog.create');
    Route::post('blogs', [BlogController::class, 'store'])->name('blogs.store')->middleware('permission:blog.create');
    Route::get('blogs/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit')->middleware('permission:blog.edit');
    Route::put('blogs/{blog}', [BlogController::class, 'update'])->name('blogs.update')->middleware('permission:blog.edit');
    Route::delete('blogs/{blog}', [BlogController::class, 'destroy'])->name('blogs.destroy')->middleware('permission:blog.delete');

    // Editor uploads (CKEditor)
    Route::post('uploads/ckeditor', [EditorUploadController::class, 'upload'])->name('ckeditor.upload');

    // Blog Categories (admin)
    Route::get('blog-categories', [BlogCategoryController::class, 'index'])->name('blog.categories.index')->middleware('permission:blog.categories.index');
    Route::get('blog-categories/create', [BlogCategoryController::class, 'create'])->name('blog.categories.create')->middleware('permission:blog.categories.create');
    Route::post('blog-categories', [BlogCategoryController::class, 'store'])->name('blog.categories.store')->middleware('permission:blog.categories.create');
    Route::get('blog-categories/{category}/edit', [BlogCategoryController::class, 'edit'])->name('blog.categories.edit')->middleware('permission:blog.categories.edit');
    Route::put('blog-categories/{category}', [BlogCategoryController::class, 'update'])->name('blog.categories.update')->middleware('permission:blog.categories.edit');
    Route::delete('blog-categories/{category}', [BlogCategoryController::class, 'destroy'])->name('blog.categories.destroy')->middleware('permission:blog.categories.delete');

    // Services CRUD (admin)
    Route::get('services', [ServiceController::class, 'index'])->name('services.index')->middleware('permission:services.index');
    Route::get('services/create', [ServiceController::class, 'create'])->name('services.create')->middleware('permission:services.create');
    Route::post('services', [ServiceController::class, 'store'])->name('services.store')->middleware('permission:services.create');
    Route::get('services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit')->middleware('permission:services.edit');
    Route::put('services/{service}', [ServiceController::class, 'update'])->name('services.update')->middleware('permission:services.edit');
    Route::delete('services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy')->middleware('permission:services.delete');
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

// Serve blog images from storage without storage:link
Route::get('/assets/blog-image/{filename}', function ($filename) {
    $path = storage_path('app/public/image/blog/'.$filename);
    if (!file_exists($path)) abort(404);
    return response()->file($path);
})->name('assets.blog.image');

// Serve blog content images (CKEditor uploads)
Route::get('/assets/blog-content-image/{filename}', function ($filename) {
    $path = storage_path('app/public/image/blog-content/'.$filename);
    if (!file_exists($path)) abort(404);
    return response()->file($path);
})->name('assets.blog.content_image');
