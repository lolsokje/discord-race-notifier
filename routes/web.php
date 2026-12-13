<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\Discord\DiscordCallbackController;
use App\Http\Controllers\Auth\Discord\DiscordRedirectController;
use App\Http\Controllers\Auth\LoginShowController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\Roles\RoleDestroyController;
use App\Http\Controllers\Roles\RoleIndexController;
use App\Http\Controllers\Roles\RoleStoreController;
use App\Http\Controllers\Roles\RoleUpdateController;
use App\Http\Controllers\Series\SeriesCreateController;
use App\Http\Controllers\Series\SeriesEditController;
use App\Http\Controllers\Series\SeriesIndexController;
use App\Http\Controllers\Series\SeriesStoreController;
use App\Http\Controllers\Series\SeriesUpdateController;
use App\Http\Controllers\Sync\RetryCalendarSyncController;
use App\Http\Controllers\Webhooks\NotificationTargets\NotificationTargetDestroyController;
use App\Http\Controllers\Webhooks\NotificationTargets\NotificationTargetStoreController;
use App\Http\Controllers\Webhooks\WebhookCreateController;
use App\Http\Controllers\Webhooks\WebhookEditController;
use App\Http\Controllers\Webhooks\WebhookIndexController;
use App\Http\Controllers\Webhooks\WebhookStoreController;
use App\Http\Controllers\Webhooks\WebhookUpdateController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth/', 'as' => 'auth.', 'middleware' => ['guest']], function () {
    Route::get('/login', LoginShowController::class)->name('show');

    Route::get('/discord/redirect', DiscordRedirectController::class)->name('discord.redirect');
    Route::get('/discord/callback', DiscordCallbackController::class)->name('discord.callback');
});

Route::group(['middleware' => ['auth']], function () {
    Route::get('/', IndexController::class)->name('index');

    Route::post('/auth/logout', LogoutController::class)->name('auth.logout');

    Route::group(['prefix' => '/roles', 'as' => 'roles.'], function () {
        Route::get('/', RoleIndexController::class)->name('index');
        Route::post('/', RoleStoreController::class)->name('store');
        Route::patch('/{role}', RoleUpdateController::class)->name('update');
        Route::delete('/{role}', RoleDestroyController::class)->name('destroy');
    });

    Route::group(['prefix' => '/series', 'as' => 'series.'], function () {
        Route::get('/', SeriesIndexController::class)->name('index');
        Route::get('/create', SeriesCreateController::class)->name('create');
        Route::post('/', SeriesStoreController::class)->name('store');
        Route::get('/{series}/edit', SeriesEditController::class)->name('edit');
        Route::patch('/{series}', SeriesUpdateController::class)->name('update');

        Route::post('/{series}/sync/retry', RetryCalendarSyncController::class)->name('sync.retry');
    });

    Route::group(['prefix' => '/webhooks', 'as' => 'webhooks.'], function () {
        Route::get('/', WebhookIndexController::class)->name('index');
        Route::get('/create', WebhookCreateController::class)->name('create');
        Route::post('/', WebhookStoreController::class)->name('store');
        Route::get('/{webhook}/edit', WebhookEditController::class)->name('edit');
        Route::patch('/{webhook}', WebhookUpdateController::class)->name('update');

        Route::group(['prefix' => '/{webhook}/targets', 'as' => 'targets.'], function () {
            Route::post('/', NotificationTargetStoreController::class)->name('store');
            Route::delete('/{target}', NotificationTargetDestroyController::class)->name('destroy')->scopeBindings();
        });
    });
});
