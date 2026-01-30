<?php

use App\Http\Controllers\AuthClientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\LoansController;
use App\Http\Controllers\LibraryClientController;

Route::get('/login', fn () => view('auth.login'));
Route::get('/register', fn () => view('auth.register'));

Route::get('/register', [AuthClientController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthClientController::class, 'register']);

Route::get('/login', [AuthClientController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthClientController::class, 'login']);

Route::post('/logout', [AuthClientController::class, 'logout'])->middleware('auth.session');
Route::get('/me', [AuthClientController::class, 'me'])->middleware('auth.session');

Route::get('/login', [AuthClientController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthClientController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthClientController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [LibraryClientController::class, 'index'])->name('dashboard');

Route::get('/books', [BooksController::class, 'index']);
Route::get('/loans/me', [LoansController::class, 'me']);

// user-service view
Route::get('/users/me', [UserClientController::class, 'me']);
Route::get('/me', [\App\Http\Controllers\UserClientController::class, 'me'])->middleware('web');

// order-service view
Route::get('/orders', [OrderClientController::class, 'index']);
Route::get('/orders/{id}', [OrderClientController::class, 'show']);

Route::post('/dashboard/loans', [LibraryClientController::class, 'loan'])
    ->name('dashboard.loans');

Route::get('/dashboard/loans/me', [LibraryClientController::class, 'myLoans'])
    ->name('dashboard.loans.me');

Route::middleware('token')->group(function () {
Route::get('/', [LibraryController::class, 'dashboard'])->name('dashboard');
Route::get('/books', [LibraryController::class, 'books'])->name('books');
});