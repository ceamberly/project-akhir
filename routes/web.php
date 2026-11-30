<?php

use App\Http\Controllers\FoodListingController;
use App\Http\Controllers\ProfileController;
use App\Models\FoodClaim;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    $incomingClaims = FoodClaim::with(['user', 'foodListing'])
        ->whereHas('foodListing', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->where('status', 'pending')
        ->latest()
        ->get();

    return view('dashboard', compact('incomingClaims'));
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

    Route::post('/food-listings/{foodListing}/claim', [\App\Http\Controllers\FoodClaimController::class, 'store'])
        ->name('food-listings.claim');

    // My Claims
    Route::get('/my-claims', [\App\Http\Controllers\MyClaimController::class, 'index'])
        ->name('my-claims.index');

    // My Food Posts
    Route::get('/my-food-posts', [FoodListingController::class, 'myPosts'])
        ->name('my-food-posts.index');

    Route::get('/my-food-posts/{foodListing}/edit', [FoodListingController::class, 'edit'])
        ->name('my-food-posts.edit');

    Route::put('/my-food-posts/{foodListing}', [FoodListingController::class, 'update'])
        ->name('my-food-posts.update');

    Route::delete('/my-food-posts/{foodListing}', [FoodListingController::class, 'destroy'])
        ->name('my-food-posts.destroy');

    // Incoming Claims
    Route::get('/incoming-claims', [\App\Http\Controllers\IncomingClaimController::class, 'index'])
        ->name('incoming-claims.index');

    Route::patch('/incoming-claims/{foodClaim}/approve', [\App\Http\Controllers\IncomingClaimController::class, 'approve'])
        ->name('incoming-claims.approve');

    Route::patch('/incoming-claims/{foodClaim}/reject', [\App\Http\Controllers\IncomingClaimController::class, 'reject'])
        ->name('incoming-claims.reject');
});

require __DIR__.'/auth.php';