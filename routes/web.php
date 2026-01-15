<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\WebAuthGuardMiddleware;

Route::get('/', function () {
    return redirect()->route('users');
});


Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/authenticate', [AuthController::class, 'authenticate'])->name('authenticate');

Route::middleware(['auth'])->group(function () {
    Route::post('store-user', [UserController::class, 'store'])->name('users.store');
    Route::get('create-user', [UserController::class, 'create'])->name('users.create');
    Route::get('users', [UserController::class, 'users'])->name('users');
    Route::get('user/{id}', [UserController::class, 'show'])->name('users.show');
    Route::put('update-user', [UserController::class, 'update'])->name('users.update');
    Route::delete('delete-user/{id}', [UserController::class, 'delete'])->name('users.delete');
    Route::get('edit-user/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';
