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
});
