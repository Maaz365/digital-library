<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\Download;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'showDataInHome'])->name('home');

Route::get('/dashboard', [HomeController::class, 'home'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// my books user
Route::middleware(['auth'])->group(function () {
    Route::get('/my-books', [UserController::class, 'myBooks'])->name('my.books');
    Route::get('/brows-books', [UserController::class, 'browsBooks'])->name('brows.books');
    Route::get('/dashboard/addbook', [UserController::class, 'addBook'])->name('addbook');
    Route::post('/dashboard/addbook', [UserController::class, 'createBook'])->name('createbook');
    Route::get('/dashboard/showbook/{book}', [UserController::class, 'show'])->name('books.showbook');
    Route::get('/dashboard/editbook/{book}', [UserController::class, 'editBook'])->name('books.edit');
    Route::put('/dashboard/editbook/{book}', [UserController::class, 'updateBook'])->name('books.update');
    Route::delete('/dashboard/deletebook/{book}', [UserController::class, 'destroyBook'])->name('books.destroy');

    Route::get('/my-favorites', [FavoriteController::class, 'myFavorites'])->name('my.favorites');
    Route::get('/favorite/{id}', [FavoriteController::class, 'toggleFavorite'])->name('favorite.book');

    Route::get('/download/{id}', [DownloadController::class, 'downloadBook'])
        ->name('books.download');
    Route::get('/my-downloads', [DownloadController::class, 'myDownloads'])->name('my.downloads');
});

Route::get('/books/search', [HomeController::class, 'search'])->name('books.search');
Route::get('/books/{book}', [HomeController::class, 'show'])->name('books.show');
Route::get('/category/{id}', [HomeController::class, 'showCategory'])->name('category.show');


// Route::get('admin/dashboard', [UserController::class, 'index'])
//     ->middleware(['auth', 'admin'])
//     ->name('admin.dashboard');
// Route::get('admin/dashboard/post', [UserController::class, 'post'])
//     ->middleware(['auth', 'admin']);
// OR
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard', [AdminController::class, 'adminDashboard'])
        ->name('admin.dashboard');

    Route::get('/dashboard/addcategory', [AdminController::class, 'addcategory'])->name('admin.addcategory');
    Route::post('/dashboard/addcategory', [AdminController::class, 'createcategory'])->name('admin.createcategory');
    Route::get('/allcategories', [AdminController::class, 'allCategories'])
        ->name('admin.allcategories');

    Route::get('/dashboard/addbook', [AdminController::class, 'addBook'])->name('admin.addbook');
    Route::post('/dashboard/addbook', [AdminController::class, 'createBook'])->name('admin.createbook');
    Route::delete('/dashboard/deletebook/{id}', [AdminController::class, 'destroyBook'])->name('admin.destroybook');

    Route::get('/allbooks', [AdminController::class, 'allBooks'])
        ->name('admin.allbooks');

    Route::get('/pending-books', [AdminController::class, 'pendingBooks'])->name('admin.pending.books');

    Route::get('/approve-book/{id}', [AdminController::class, 'approveBook'])->name('admin.approve.book');

    Route::get('/reject-book/{id}', [AdminController::class, 'rejectBook'])->name('admin.reject.book');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
