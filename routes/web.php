<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\BusinessInfoController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\PublicContentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingPageController::class, 'index'])->name('home');
Route::get('/layanan', [PublicContentController::class, 'servicesIndex'])->name('services.index');
Route::get('/layanan/{slug}', [PublicContentController::class, 'serviceShow'])->name('services.show');
Route::get('/proyek', [PublicContentController::class, 'projectsIndex'])->name('projects.index');
Route::get('/proyek/{project:slug}', [PublicContentController::class, 'projectShow'])->name('projects.show');
Route::get('/artikel', [PublicContentController::class, 'articlesIndex'])->name('articles.index');
Route::get('/artikel/{article:slug}', [PublicContentController::class, 'articleShow'])->name('articles.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return inertia('Dashboard');
    })->name('dashboard');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('articles', ArticleController::class)->except(['show']);
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('projects', ProjectController::class)->except(['show']);
        Route::resource('gallery', GalleryController::class);
        Route::resource('testimonials', TestimonialController::class);
        Route::resource('faqs', FaqController::class);
        Route::get('settings/business-info', [BusinessInfoController::class, 'edit'])->name('business-info.edit');
        Route::post('settings/business-info', [BusinessInfoController::class, 'update'])->name('business-info.update');
    });
});

require __DIR__.'/settings.php';
