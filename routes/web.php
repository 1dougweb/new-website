<?php

use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\InsightsController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('sobre', [PageController::class, 'sobre'])->name('sobre');
Route::get('showcase', [PageController::class, 'showcase'])->name('showcase');
Route::get('contato', [PageController::class, 'contato'])->name('contato');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {
    Route::get('insights', [InsightsController::class, 'index'])->name('admin.insights');
    Route::get('insights/stats', [InsightsController::class, 'getStats'])->name('admin.insights.stats');

    // Blog routes
    Route::get('blog', [AdminBlogController::class, 'index'])->name('admin.blog.index');
    Route::get('blog/create', [AdminBlogController::class, 'create'])->name('admin.blog.create');
    Route::post('blog', [AdminBlogController::class, 'store'])->name('admin.blog.store');
    Route::get('blog/{id}/edit', [AdminBlogController::class, 'edit'])->name('admin.blog.edit');
    Route::put('blog/{id}', [AdminBlogController::class, 'update'])->name('admin.blog.update');
    Route::post('blog/{id}', [AdminBlogController::class, 'update'])->name('admin.blog.update.post'); // For file uploads with method spoofing
    Route::delete('blog/{id}', [AdminBlogController::class, 'destroy'])->name('admin.blog.destroy');
    Route::post('blog/upload-image', [AdminBlogController::class, 'uploadImage'])->name('admin.blog.upload-image');

    // Categories routes
    Route::get('categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // Tags routes
    Route::get('tags', [TagController::class, 'index'])->name('admin.tags.index');
    Route::post('tags', [TagController::class, 'store'])->name('admin.tags.store');
    Route::put('tags/{tag}', [TagController::class, 'update'])->name('admin.tags.update');
    Route::delete('tags/{tag}', [TagController::class, 'destroy'])->name('admin.tags.destroy');

    // Comments routes
    Route::get('comments', [AdminCommentController::class, 'index'])->name('admin.comments.index');
    Route::put('comments/{comment}/approve', [AdminCommentController::class, 'approve'])->name('admin.comments.approve');
    Route::put('comments/{comment}/reject', [AdminCommentController::class, 'reject'])->name('admin.comments.reject');
    Route::put('comments/{comment}/spam', [AdminCommentController::class, 'spam'])->name('admin.comments.spam');
    Route::put('comments/{comment}', [AdminCommentController::class, 'update'])->name('admin.comments.update');
    Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])->name('admin.comments.destroy');
    Route::post('comments/bulk-action', [AdminCommentController::class, 'bulkAction'])->name('admin.comments.bulk-action');
});

// Service Pages
Route::prefix('servicos')->name('services.')->group(function () {
    Route::get('wordpress', [PageController::class, 'wordpress'])->name('wordpress');
    Route::get('laravel', [PageController::class, 'laravel'])->name('laravel');
    Route::get('vuejs', [PageController::class, 'vuejs'])->name('vuejs');
    Route::get('nuxtjs', [PageController::class, 'nuxtjs'])->name('nuxtjs');
    Route::get('blogs', [PageController::class, 'blogs'])->name('blogs');
    Route::get('lojas-virtuais', [PageController::class, 'ecommerce'])->name('ecommerce');
});

// Blog Pages (Public)
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('{slug}', [BlogController::class, 'show'])->name('show');
});

// Comments (Public)
Route::post('blog/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::put('comments/{comment}', [CommentController::class, 'update'])->middleware('auth')->name('comments.update');
Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->middleware('auth')->name('comments.destroy');

// Development Pages
Route::get('dev/circuit', [PageController::class, 'circuitDev'])->name('dev.circuit');

// Sitemap
Route::get('sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

// Webhook Evolution API
Route::post('webhook/evolution-api', [\App\Http\Controllers\WebhookController::class, 'handle'])
    ->name('webhook.evolution-api')
    ->middleware('throttle:60,1');

require __DIR__.'/settings.php';
