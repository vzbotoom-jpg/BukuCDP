<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\MyLibraryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// ==================== GUEST ROUTES (TIDAK PERLU LOGIN) ====================
Route::middleware(['guest'])->group(function () {
    // Halaman Authentication
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
});

// ==================== PUBLIC ROUTES (SEMUA BISA AKSES) ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/book/{slug}', [HomeController::class, 'show'])->name('book.show');
Route::get('/book/{slug}/read/{chapterNumber?}', [HomeController::class, 'read'])->name('book.read');
Route::get('/categories/{slug}', [HomeController::class, 'byCategory'])->name('books.by-category');
Route::get('/search', [HomeController::class, 'search'])->name('books.search');

// ==================== AUTH ROUTES (HARUS LOGIN) ====================
Route::middleware(['auth'])->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // ==================== USER ROUTES ====================
    Route::prefix('user')->name('user.')->group(function () {
        // Profil
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
        
        // Pustaka
        Route::get('/my-library', [MyLibraryController::class, 'index'])->name('my-library');
        Route::post('/book/{book}/download', [MyLibraryController::class, 'download'])->name('book.download');
        Route::delete('/book/{book}/remove', [MyLibraryController::class, 'removeFromLibrary'])->name('book.remove');
    });
    
    // ==================== ADMIN ROUTES (HANYA ADMIN) ====================
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Manajemen Buku (CRUD)
        Route::resource('books', BookController::class);
        
        // Manajemen Chapter
        Route::get('/books/{book}/chapters', [BookController::class, 'chapters'])->name('books.chapters');
        Route::post('/books/{book}/chapters', [BookController::class, 'addChapter'])->name('books.add-chapter');
        Route::get('/books/{book}/chapters/{chapter}/edit', [BookController::class, 'editChapter'])->name('books.edit-chapter');
        Route::put('/books/{book}/chapters/{chapter}', [BookController::class, 'updateChapter'])->name('books.update-chapter');
        Route::delete('/books/{book}/chapters/{chapter}', [BookController::class, 'deleteChapter'])->name('books.delete-chapter');
        
        // Manajemen Media Chapter
        Route::post('/chapters/{chapter}/media', [BookController::class, 'addMedia'])->name('chapters.add-media');
        Route::delete('/media/{media}', [BookController::class, 'deleteMedia'])->name('media.delete');
    });
});

// ==================== FALLBACK ROUTE (HALAMAN 404) ====================
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});