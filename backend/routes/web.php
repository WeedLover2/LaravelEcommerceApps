<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

//user routes
Route::middleware(['auth', 'verfied'])->group(function () {
    // Dashboard User
    Route::get('/dashboard', function (){
        return view('user.dashboard');
    })->name('dashboard');
    // Profile User (default breeze)
    Route::get('profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

//admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    Route::get('/dashboard', function() {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

require __DIR__.'/auth.php';
