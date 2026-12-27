<?php

declare(strict_types=1);

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;
use Pteroca\PterodactylAddon\Http\Controllers\AuthorizeController;

// The signed token authenticates this cross-site form post, so it carries no CSRF token.
Route::post('/authorize', AuthorizeController::class)->withoutMiddleware(PreventRequestForgery::class)->name('authorize');
