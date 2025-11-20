<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Models\User;

// Home route
Route::get('/', function () {
    return view('welcome');
});

// Auth Routes (Views)
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');

// Auth API Routes
Route::post('/api/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/api/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/api/logout', [AuthController::class, 'logout'])->name('api.logout');

// Users API
Route::get('/api/users', [AuthController::class, 'getUsers'])->name('api.users');
Route::put('/api/users/{id}', [AuthController::class, 'updateUser'])->name('api.users.update');
Route::delete('/api/users/{id}', [AuthController::class, 'deleteUser'])->name('api.users.delete');

// Dashboard & Tables - Protected routes
Route::middleware(['auth'])->group(function () {

    // Dashboard main page
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tables page with users + pagination + search
    Route::get('/tables', [DashboardController::class, 'tables'])->name('tables');

});


// Search & Create Users
Route::get('/search-users', [AuthController::class, 'search'])->name('search.users');
Route::post('/users', [AuthController::class, 'createUser'])->name('users.create');

// Get current authenticated user
Route::get('/current-user', function () {
    return response()->json(auth()->user());
})->middleware('auth');
