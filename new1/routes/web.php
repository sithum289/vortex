<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use Illuminate\Notifications\Action;
use Illuminate\Support\Facades\Session;
use Psy\VersionUpdater\Checker;
use App\Http\Middleware\Checkuser;

Route::get('/index', [UserController::class, 'index']);
Route::get('/', [UserController::class, 'main']);
Route::get('/jersy', [UserController::class, 'jersy']);
Route::get('/a1/{image}', [UserController::class, 'a1']);
Route::get('/h1/{image}', [UserController::class, 'h1']);
Route::get('/o1/{image}', [UserController::class, 'o1']);
Route::get('/register', [UserController::class, 'register']);
Route::get('/login', [UserController::class, 'login']);
Route::get('/about', [UserController::class, 'about']);
Route::get('/order', [UserController::class, 'order']);
Route::post('order', [UserController::class, 'storeorder'])->name('order.post');
Route::post('register', [UserController::class, 'store'])->name('register.post');
Route::post('login', [UserController::class, 'check'])->name('login.post');
Route::get('/order', [UserController::class, 'showOrderPage']);
Route::get('/logout', function () {
    Session::flush();
    return redirect('/login')->with('success', 'Logged out successfully.');
});

Route::middleware(['auth.check'])->group(function () {
    Route::get('/admin', [UserController::class, 'index1'])->name('admin.index1');
    Route::get('/mainlg', [UserController::class, 'mainlg']);
});












