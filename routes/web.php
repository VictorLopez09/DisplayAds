<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdCollectionController;
use App\Http\Controllers\AdMediaController;
use App\Http\Controllers\PublicAdScreenController;

Route::get('/pantallas/{slug}', [PublicAdScreenController::class, 'show'])
    ->name('screens.ads.show');

Route::prefix('admin/publicidad')
    ->name('admin.ads.')
    ->group(function () {
        Route::get('/', [AdCollectionController::class, 'index'])->name('index');

        Route::get('/crear', [AdCollectionController::class, 'create'])->name('create');
        Route::post('/', [AdCollectionController::class, 'store'])->name('store');

        Route::get('/{collection}/archivos', [AdMediaController::class, 'create'])->name('media.create');
        Route::post('/{collection}/archivos', [AdMediaController::class, 'store'])->name('media.store');

        Route::delete('/archivo/{media}', [AdMediaController::class, 'destroy'])->name('media.destroy');
        Route::get('/archivo/{media}/editar', [AdMediaController::class, 'edit'])->name('media.edit');
        Route::put('/archivo/{media}', [AdMediaController::class, 'update'])->name('media.update');
    });
