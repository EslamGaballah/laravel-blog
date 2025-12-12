<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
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

     Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});


Route::resource('categories', CategoriesController::class);

// Route::get('categories',[CategoriesController::class, 'index'])->name('categories.index');
// Route::get('categories/create', [CategoriesController::class, 'create'])->name('categories.create');
// Route::post('categories/store', [CategoriesController::class, 'store'])->name('categories.store');
// Route::get('categories/show/{id}', [CategoriesController::class, 'show'])->name('categories.show');
// Route::get('categories/edit/{id}', [CategoriesController::class, 'edit'])->name('categories.edit');
// Route::put('categories/update/{id}', [CategoriesController::class, 'update'])->name('categories.update');
// Route::delete('categories/{id}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

Route::resource('posts', PostController::class);

Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
    ->name('comments.store');
Route::post('/comments/{comment}/edit', [CommentController::class, 'edit'])
    ->name('comments.edit');
Route::put('/comments/{comment}', [CommentController::class, 'update'])
    ->name('comments.update');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
    ->name('comments.destroy');















require __DIR__.'/auth.php';
