<?php

use App\Http\Controllers\FoodListingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Food Listings
    Route::get('/food-listings', [FoodListingController::class, 'index'])
        ->name('food-listings.index');

    Route::get('/food-listings/create', [FoodListingController::class, 'create'])
        ->name('food-listings.create');

    Route::post('/food-listings', [FoodListingController::class, 'store'])
        ->name('food-listings.store');

    // Food Claims
    Route::post('/food-listings/{foodListing}/claim', [\App\Http\Controllers\FoodClaimController::class, 'store'])
        ->name('food-listings.claim');

    
    Route::get('/my-claims', [\App\Http\Controllers\MyClaimController::class, 'index'])
        ->name('my-claims.index');


});

require __DIR__.'/auth.php';