<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Pteroca\PterodactylAddon\Http\Controllers\ApiKeyController;
use Pteroca\PterodactylAddon\Http\Controllers\VersionController;

Route::get('/version', VersionController::class)->name('version');
Route::post('/users/{user:id}/api-keys', [ApiKeyController::class, 'store'])->name('api-keys.store');
Route::delete('/users/{user:id}/api-keys/{identifier}', [ApiKeyController::class, 'delete'])->name('api-keys.delete');
