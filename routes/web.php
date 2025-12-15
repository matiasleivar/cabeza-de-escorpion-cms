<?php

use App\Http\Controllers\Admin\GalleryController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\PublicGalleryController;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| RUTAS DEL SISTEMA (AUTH / PROFILE)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/', fn () => view('admin.dashboard'))
            ->name('dashboard');

        // CRUD de páginas (admin.pages.*)
        Route::resource('pages', PageController::class);

        // 👇 Galleries
        Route::resource('galleries', GalleryController::class)
            ->only(['index', 'create', 'store', 'destroy']);

    });

/*
|--------------------------------------------------------------------------
| PÁGINAS PÚBLICAS (SIEMPRE AL FINAL)
|--------------------------------------------------------------------------
*/

// 🔹 GALERÍAS PÚBLICAS
Route::get('/galerias', [PublicGalleryController::class, 'index'])
    ->name('public.galleries.index');

Route::get('/galerias/{gallery:slug}', [PublicGalleryController::class, 'show'])
    ->name('public.galleries.show');

/*
|--------------------------------------------------------------------------
| RUTA CATCH-ALL (SIEMPRE AL FINAL)
|--------------------------------------------------------------------------
*/
Route::get('/{slug}', [PublicPageController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('public.page');


