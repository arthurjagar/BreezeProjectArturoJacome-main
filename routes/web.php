<?php

use App\Http\Controllers\ProfileController;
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

Route::middleware(['auth'])->group(function () {
    
    // View 1 Route
    Route::get('/admin/dashboard', function () {
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized action. You are not an admin.');
        }
        return view('admin.dashboard');
    });

    // View 2 Route
    Route::get('/admin/settings', function () {
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized action. You are not an admin.');
        }
        return view('admin.settings');
    });

});

require __DIR__.'/auth.php';
