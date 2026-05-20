<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Models\Post;

Route::get('/', function () {

    $posts = Post::latest()->get();

    return view('index', [
        'posts' => $posts,
    ]);

});

Route::get('/', [PostController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/post/{post:slug}', function (App\Models\Post $post) {
    return view('post-detail', compact('post'));
})->name('posts.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'can:write-post'])->group(function () {
    Route::get('/studio/new', [App\Http\Controllers\PostController::class, 'create'])->name('posts.create');
    Route::post('/studio/new', [App\Http\Controllers\PostController::class, 'store'])->name('posts.store');
});

Route::middleware(['auth'])->group(function () {
    // Rute untuk menampilkan form edit
    Route::get('/post/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    
    // Rute untuk memproses update (menggunakan PUT atau PATCH)
    Route::put('/post/{post}', [PostController::class, 'update'])->name('posts.update');
    
    // Rute untuk hapus (sekarang bisa diakses penulis juga sesuai logika controller)
    Route::delete('/post/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [PostController::class, 'dashboard'])->name('dashboard');
    // ... rute lainnya
});

require __DIR__.'/auth.php';
