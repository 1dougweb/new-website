<?php

use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

Route::post('/chatbot/lead', [ChatbotController::class, 'store'])->name('api.chatbot.lead');

// Search routes
Route::post('/search', [SearchController::class, 'search'])->name('api.search');
Route::post('/search/log', [SearchController::class, 'logClick'])->name('api.search.log');

// Analytics routes
Route::post('/analytics/page-view', [AnalyticsController::class, 'logPageView'])->name('api.analytics.page-view');
Route::post('/analytics/click', [AnalyticsController::class, 'logClick'])->name('api.analytics.click');

// Share and link copy tracking routes
Route::post('/share/track', [\App\Http\Controllers\ShareController::class, 'track'])
    ->middleware('throttle:60,1')
    ->name('api.share.track');
Route::post('/link-copy/track', [\App\Http\Controllers\LinkCopyController::class, 'track'])
    ->middleware('throttle:60,1')
    ->name('api.link-copy.track');
