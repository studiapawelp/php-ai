<?php

use App\Http\Controllers\EmailGeneratorController;
use App\Http\Controllers\EmailHistoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('landing');
})->name('landing');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [EmailGeneratorController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/generate', [EmailGeneratorController::class, 'generate'])->name('emails.generate');

    Route::get('/history', [EmailHistoryController::class, 'index'])->name('history.index');
    Route::get('/history/{emailGeneration}', [EmailHistoryController::class, 'show'])->name('history.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
