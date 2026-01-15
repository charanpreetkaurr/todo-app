<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $total = $user->todos()->count();
    $completed = $user->todos()->where('status', 'completed')->count();
    $pending = $user->todos()->where('status', 'pending')->count();

    return view('dashboard', compact('total', 'completed', 'pending'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('todos', \App\Http\Controllers\TodoController::class);
});

require __DIR__ . '/auth.php';
