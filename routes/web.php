<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    if (Auth::check()) {
        return redirect()->route('dashboard');
    } else {
        return redirect()->route('login');
    }

});


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', ])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [MainController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/post/create', [MainController::class, 'createPost'])->name('posts.create');
    Route::post('/post/create', [MainController::class, 'storePost'])->name('posts.store');
    Route::get('/post/delete/{id}', [MainController::class, 'deletePost'])->name('posts.delete');
});

require __DIR__.'/auth.php';
