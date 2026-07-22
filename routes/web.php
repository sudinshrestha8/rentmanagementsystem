<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Property Management
|--------------------------------------------------------------------------
|
| Authenticated landlords manage their own portfolio. Mutating endpoints are
| rate-limited. Authorization is enforced via PropertyPolicy on every action.
|
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/properties', [PropertyController::class, 'index'])
        ->name('properties.index');

    Route::get('/properties/create', [PropertyController::class, 'create'])
        ->name('properties.create');

    Route::post('/properties', [PropertyController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('properties.store');

    Route::get('/properties/{property}', [PropertyController::class, 'show'])
        ->whereNumber('property')
        ->name('properties.show');

    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])
        ->whereNumber('property')
        ->name('properties.edit');

    Route::put('/properties/{property}', [PropertyController::class, 'update'])
        ->middleware('throttle:30,1')
        ->whereNumber('property')
        ->name('properties.update');

    Route::patch('/properties/{property}', [PropertyController::class, 'update'])
        ->middleware('throttle:30,1')
        ->whereNumber('property');

    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])
        ->middleware('throttle:15,1')
        ->whereNumber('property')
        ->name('properties.destroy');

    Route::post('/properties/{property}/restore', [PropertyController::class, 'restore'])
        ->middleware('throttle:15,1')
        ->whereNumber('property')
        ->name('properties.restore');
});

require __DIR__.'/auth.php';
