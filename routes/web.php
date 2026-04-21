<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Resident\DashboardController as ResidentDashboardController;
use App\Http\Controllers\Resident\GatePassController as ResidentGatePassController;
use App\Http\Controllers\Resident\ReservationController as ResidentReservationController;
use App\Http\Controllers\Staff\ReservationReviewController;
use App\Http\Controllers\Staff\VerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/verify/{token}', [VerificationController::class, 'show'])->name('verification.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
        Route::resource('users', AdminUserController::class)->except(['show', 'destroy']);
        Route::resource('facilities', AdminFacilityController::class)->except(['show', 'destroy']);
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [AdminReportController::class, 'pdf'])->name('reports.pdf');
    });

    Route::prefix('staff')->name('staff.')->middleware('role:admin,staff')->group(function () {
        Route::get('/reservations', [ReservationReviewController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/{reservation}', [ReservationReviewController::class, 'show'])->name('reservations.show');
        Route::patch('/reservations/{reservation}', [ReservationReviewController::class, 'update'])->name('reservations.update');
        Route::get('/reservations/{reservation}/slip', [ReservationReviewController::class, 'reservationSlip'])->name('reservations.slip');
        Route::get('/reservations/{reservation}/gate-pass', [ReservationReviewController::class, 'gatePass'])->name('reservations.gate-pass');
        Route::get('/verify', [VerificationController::class, 'form'])->name('verification.form');
    });

    Route::prefix('resident')->name('resident.')->middleware('role:resident')->group(function () {
        Route::get('/dashboard', ResidentDashboardController::class)->name('dashboard');
        Route::get('/reservations', [ResidentReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/create', [ResidentReservationController::class, 'create'])->name('reservations.create');
        Route::post('/reservations', [ResidentReservationController::class, 'store'])->name('reservations.store');
        Route::get('/reservations/{reservation}', [ResidentReservationController::class, 'show'])->name('reservations.show');
        Route::get('/gate-passes/{gatePass}', [ResidentGatePassController::class, 'show'])->name('gate-passes.show');
        Route::get('/gate-passes/{gatePass}/download', [ResidentGatePassController::class, 'download'])->name('gate-passes.download');
    });
});
