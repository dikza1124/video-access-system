<?php

use Illuminate\Support\Facades\Route;

// AUTH Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

// USER Controllers
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserVideoController;
use App\Http\Controllers\AccessRequestController;

// ADMIN Controllers
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminVideoController;
use App\Http\Controllers\Admin\AdminAccessRequestController;


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');


/*
|--------------------------------------------------------------------------
| ROOT → REDIRECT KE LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| USER ROUTES (/user/…)
|--------------------------------------------------------------------------
*/
Route::prefix('user')->middleware(['auth'])->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    // LIST VIDEO
    Route::get('/videos', [UserVideoController::class, 'index'])
        ->name('user.videos');

    // NONTON VIDEO SETELAH DI-APPROVE
    Route::get('/videos/watch/{id}', [UserVideoController::class, 'watch'])
        ->name('user.videos.watch');

    /*
    |--------------------------------------------------------------------------
    | INI ROUTE YANG DIPAKAI BLADE → route('video.request')
    |--------------------------------------------------------------------------
    */
    Route::post('/video/{id}/request', [AccessRequestController::class, 'requestAccess'])
        ->name('video.request');

    // DAFTAR PERMINTAAN USER
    Route::get('/my-requests', [AccessRequestController::class, 'userRequests'])
        ->name('user.requests');

    // VIDEO YANG SUDAH AKTIF
    Route::get('/my-access', [AccessRequestController::class, 'activeAccess'])
        ->name('user.active');

    // RIWAYAT AKSES
    Route::get('/my-history', [AccessRequestController::class, 'history'])
        ->name('user.history');
});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (/admin/…)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'is_admin'])->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD Video
    Route::resource('videos', AdminVideoController::class)
        ->names('admin.videos');

    // PERMINTAAN AKSES — ADMIN
    Route::get('/requests', [AdminAccessRequestController::class, 'index'])
        ->name('admin.requests.index');

    Route::post('/requests/{id}/approve', [AdminAccessRequestController::class, 'approve'])
        ->name('admin.requests.approve');

    Route::post('/requests/{id}/reject', [AdminAccessRequestController::class, 'reject'])
        ->name('admin.requests.reject');
});
