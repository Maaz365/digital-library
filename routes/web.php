<?php

use App\Http\Controllers\{
    AdminController,
    DownloadController,
    FavoriteController,
    HomeController,
    ProfileController,
    UserController,
    MessageController,
    ContactController,
    LanguageController
};
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'showDataInHome'])->name('home');

Route::get('/dashboard', [HomeController::class, 'home'])
    ->middleware(['auth', 'verified', 'check.status'])
    ->name('dashboard');

Route::get('/books/search', [HomeController::class, 'search'])->name('books.search');
Route::get('/books/{book}', [HomeController::class, 'show'])->name('books.show');
Route::get('/category/{id}', [HomeController::class, 'showCategory'])->name('category.show');
// contact
Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.status'])->group(function () {

    // Books
    Route::controller(UserController::class)->group(function () {
        Route::get('/my-books', 'myBooks')->name('my.books');
        Route::get('/brows-books', 'browsBooks')->name('brows.books');

        Route::get('/dashboard/addbook', 'addBook')->name('addbook');
        Route::post('/dashboard/addbook', 'createBook')->name('createbook');

        Route::get('/dashboard/showbook/{book}', 'show')->name('books.showbook');
        Route::get('/dashboard/editbook/{book}', 'editBook')->name('books.edit');
        Route::put('/dashboard/editbook/{book}', 'updateBook')->name('books.update');
        Route::delete('/dashboard/deletebook/{book}', 'destroyBook')->name('books.destroy');
    });

    // Favorites
    Route::controller(FavoriteController::class)->group(function () {
        Route::get('/my-favorites', 'myFavorites')->name('my.favorites');
        Route::get('/favorite/{id}', 'toggleFavorite')->name('favorite.book');
    });

    // Downloads
    Route::controller(DownloadController::class)->group(function () {
        Route::get('/download/{id}', 'downloadBook')->name('books.download');
        Route::get('/my-downloads', 'myDownloads')->name('my.downloads');
    });
});

/*
|--------------------------------------------------------------------------
| Chat
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->post('/contact-admin', [MessageController::class, 'contactAdmin'])
    ->name('contact.admin');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'admin', 'check.status'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');

    // Categories
    Route::controller(AdminController::class)->group(function () {
        Route::get('/dashboard/addcat', 'addcategory')->name('admin.addcategory');
        Route::post('/dashboard/addcat', 'createcategory')->name('admin.createcategory');
        Route::get('/dashboard/editcat/{cat}', 'editCategory')->name('admin.editcat');
        Route::put('/dashboard/editcat/{cat}', 'updateCategory')->name('admin.updatecat');
        Route::delete('/dashboard/deletecat/{id}', 'destroyCategory')->name('admin.destroycat');
    });

    // Books
    Route::controller(AdminController::class)->group(function () {
        Route::get('/dashboard/addbook', 'addBook')->name('admin.addbook');
        Route::post('/dashboard/addbook', 'createBook')->name('admin.createbook');
        Route::get('/dashboard/showbook/{book}', 'showBook')->name('admin.showbook');
        Route::get('/dashboard/editbook/{book}', 'editBook')->name('admin.editbook');
        Route::put('/dashboard/editbook/{book}', 'updateBook')->name('admin.updatebook');
        Route::delete('/dashboard/deletebook/{id}', 'destroyBook')->name('admin.destroybook');
    });

    // Lists
    Route::get('/allcategories', [AdminController::class, 'allCategories'])->name('admin.allcategories');
    Route::get('/allbooks', [AdminController::class, 'allBooks'])->name('admin.allbooks');

    // Approval
    Route::get('/pending-books', [AdminController::class, 'pendingBooks'])->name('admin.pending.books');
    Route::get('/approve-book/{id}', [AdminController::class, 'approveBook'])->name('admin.approve.book');
    Route::get('/reject-book/{id}', [AdminController::class, 'rejectBook'])->name('admin.reject.book');

    // Users
    Route::get('/users', [AdminController::class, 'allUsers'])->name('admin.users');
    Route::patch('/users/{id}/role', [AdminController::class, 'updateRole'])->name('admin.users.role');
    Route::patch('/users/{id}/status', [AdminController::class, 'toggleStatus'])->name('admin.users.status');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.delete');

    // about
    Route::get('/about', [AdminController::class, 'editAbout'])->name('admin.about.edit');
    Route::post('/about/update', [AdminController::class, 'updateAbout'])->name('admin.about.update');
    // contact
    Route::get('/contact', [AdminController::class, 'editContact'])->name('admin.contact.edit');
    Route::post('/contact/update', [AdminController::class, 'updateContact'])->name('admin.contact.update');
    Route::get('/contact/messages', [AdminController::class, 'userMessages'])
        ->name('admin.contact.messages');
});

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::view('/privacy', 'privacy')->name('privacy');

// language routes:
Route::get('/add-language', [LanguageController::class, 'addLanguage'])
    ->name('languages.add');
Route::post('/languages/store', [LanguageController::class, 'store'])
    ->name('languages.store');
Route::get('/all-languages', [LanguageController::class, 'allLanguages'])
    ->name('languages.all');
Route::get('/edit-language/{language}', [LanguageController::class, 'editLanguage'])
    ->name('languages.edit');
Route::put('/languages/update/{id}', [LanguageController::class, 'update'])
    ->name('languages.update');
Route::delete('/languages/delete/{id}', [LanguageController::class, 'destroy'])
    ->name('languages.delete');
    
require __DIR__ . '/auth.php';
