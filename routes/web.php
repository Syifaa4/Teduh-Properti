<?php
use App\Http\Controllers\{AuthController,DashboardController,ReportController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->middleware('auth');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('reports', ReportController::class);
});
