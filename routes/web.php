<?php

use App\Http\Controllers\Admin\LogbookController as AdminLogbookController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Staff\LogbookController as StaffLogbookController;
use App\Http\Controllers\Verifier\LogbookController as VerifierLogbookController;
use Illuminate\Support\Facades\Route;

// Redirect root
Route::get('/', fn () => redirect()->route('login'));

// Auth
Route::get('/login',   [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',  [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');

    Route::resource('users', AdminUserController::class)->except(['show']);

    Route::get   ('/assignments',              [AdminUserController::class, 'assignmentIndex'])  ->name('assignments.index');
    Route::post  ('/assignments',              [AdminUserController::class, 'assignmentStore'])  ->name('assignments.store');
    Route::delete('/assignments/{assignment}', [AdminUserController::class, 'assignmentDestroy'])->name('assignments.destroy');

    Route::get('/logbooks',           [AdminLogbookController::class, 'index'])->name('logbooks.index');
    Route::get('/logbooks/{logbook}', [AdminLogbookController::class, 'show']) ->name('logbooks.show');
    Route::get('/activity-logs',      [AdminLogbookController::class, 'activityLogs'])->name('activity-logs');
});

// Staff
Route::prefix('staff')->name('staff.')->middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/dashboard', fn () => view('staff.dashboard'))->name('dashboard');

    Route::get ('/logbooks',           [StaffLogbookController::class, 'index']) ->name('logbooks.index');
    Route::get ('/logbooks/create',    [StaffLogbookController::class, 'create'])->name('logbooks.create');
    Route::post('/logbooks',           [StaffLogbookController::class, 'store']) ->name('logbooks.store');
    Route::get ('/logbooks/{logbook}', [StaffLogbookController::class, 'show'])  ->name('logbooks.show');
});

// Verifier
Route::prefix('verifier')->name('verifier.')->middleware(['auth', 'role:verifier'])->group(function () {
    Route::get ('/dashboard', fn () => view('verifier.dashboard'))->name('dashboard');

    Route::get ('/logbooks',                  [VerifierLogbookController::class, 'index']) ->name('logbooks.index');
    Route::get ('/logbooks/{logbook}',        [VerifierLogbookController::class, 'show'])  ->name('logbooks.show');
    Route::post('/logbooks/{logbook}/verify', [VerifierLogbookController::class, 'verify'])->name('logbooks.verify');
});
