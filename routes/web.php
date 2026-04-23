<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClgController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardContentController; 
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\EventController;

// =============================
// 🌐 Public Static Pages
// =============================
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/event', [ClgController::class, 'event'])->name('event');
Route::get('/about', [ClgController::class, 'about'])->name('about');
Route::get('/contact', [ClgController::class, 'contact'])->name('contact');


// =============================
// 👨‍💼 Admin Auth & Registration
// =============================

// Admin Registration + OTP
Route::get('/admin/register', [AdminController::class, 'admin_register'])->name('admin_register');
Route::post('/admin/register', [AdminController::class, 'register'])->name('admin.register.submit');
Route::get('/admin/register/otp', [AdminController::class, 'showRegisterOtpForm'])->name('admin.register.otp.form');
Route::post('/admin/register/otp', [AdminController::class, 'verifyRegisterOtp'])->name('admin.register.otp.verify');

// Admin Login + OTP
Route::get('/admin/login', [AdminAuthController::class, 'loginForm'])->name('admin_login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/otp', [AdminAuthController::class, 'showOtpForm'])->name('admin.otp.form');
Route::post('/admin/otp', [AdminAuthController::class, 'verifyOtp'])->name('otp_verify');

// Admin Logout
Route::post('/admin/logout', function () {
    session()->forget('admin');
    return redirect()->route('home')->with('success', 'Logged out successfully.');
})->name('admin.logout');


// =============================
// 📊 Admin Dashboard (Protected)
// =============================
Route::middleware('admin.auth')->group(function () {
    Route::get('/dashboard', [DashboardContentController::class, 'index'])->name('dashboard.home');
    Route::get('/dashboard/content/edit', [DashboardContentController::class, 'editAll'])->name('dashboard.edit');
    Route::post('/dashboard/content/update', [DashboardContentController::class, 'updateAll'])->name('dashboard.update');
});


// =============================
// 🎓 Student Auth & Profile
// =============================

// Registration + OTP
Route::get('/student/register', [StudentAuthController::class, 'registerForm'])->name('student_register');
Route::post('/student/register', [StudentAuthController::class, 'register'])->name('student_register.store');
Route::get('/student/otp', [StudentAuthController::class, 'showOtpForm'])->name('student.otp.form');
Route::post('/student/otp', [StudentAuthController::class, 'verifyOtp'])->name('student.otp.verify');

// Login + Profile
Route::get('/student/login', [StudentAuthController::class, 'loginForm'])->name('student_login');
Route::post('/student/login', [StudentAuthController::class, 'login'])->name('student_login.submit');
Route::get('/student/profile', [StudentAuthController::class, 'profile'])
    ->name('student.profile')
    ->middleware('student.auth');

// Logout
Route::post('/student/logout', [StudentAuthController::class, 'logout'])->name('student.logout');


// =============================
// 🎫 Event Registration (Student only)
// =============================
Route::middleware('student.auth')->group(function () {
    Route::get('/event/register', [EventController::class, 'create'])->name('event_register');
    Route::post('/event/register', [EventController::class, 'store'])->name('event_register.store');
});


// =============================
// 🔑 Student Forgot/Reset Password
// =============================
Route::get('/student/forgot-password', [StudentAuthController::class, 'forgotPasswordForm'])->name('student.forgotPassword');
Route::post('/student/forgot-password', [StudentAuthController::class, 'sendResetOtp'])->name('student.sendResetOtp');
Route::get('/student/verify-reset-otp', [StudentAuthController::class, 'resetOtpForm'])->name('student.reset.verifyOtpForm');
Route::post('/student/verify-reset-otp', [StudentAuthController::class, 'verifyResetOtp'])->name('student.reset.verifyOtp');
Route::get('/student/reset-password', [StudentAuthController::class, 'resetPasswordForm'])->name('student.reset.passwordForm');
Route::post('/student/reset-password', [StudentAuthController::class, 'resetPassword'])->name('student.reset.password');
