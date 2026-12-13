<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CourtController as AdminCourtController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\VenueController as AdminVenueController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\MidtransCallbackController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\VenueController;
use Illuminate\Support\Facades\Route;

// Midtrans Webhook Callback
Route::post('/midtrans/callback', [MidtransCallbackController::class, 'handle'])->name('midtrans.callback');

// Chatbot Gemini AI
Route::post('/chat/gemini', [ChatController::class, 'ask'])
    ->middleware('throttle:10,1,chat')
    ->name('chat.gemini');

// Publik (Tanpa Login)
Route::get('/', [VenueController::class, 'home'])->name('home');
Route::get('/explore', [VenueController::class, 'explore'])->name('venues.explore');
Route::get('/venues/{venue:slug}', [VenueController::class, 'show'])->name('venues.show');
Route::view('/syarat-ketentuan', 'terms')->name('terms');
Route::view('/kebijakan-privasi', 'privacy')->name('privacy');

// Fitur Main Bersama (Matchmaking)
Route::get('/matches', [MatchController::class, 'index'])->name('matches.index');
Route::middleware('auth')->group(function () {
    Route::post('/matches', [MatchController::class, 'store'])->name('matches.store');
    Route::post('/matches/{sportMatch}/join', [MatchController::class, 'join'])->name('matches.join');
    Route::post('/matches/{sportMatch}/leave', [MatchController::class, 'leave'])->name('matches.leave');
});

// Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1,login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/verify-otp', [OtpController::class, 'show'])->name('otp.verify.form');
    Route::post('/verify-otp', [OtpController::class, 'verify'])->middleware('throttle:5,1,otp_verify')->name('otp.verify');
    Route::post('/resend-otp', [OtpController::class, 'resend'])->middleware('throttle:3,1,otp_resend')->name('otp.resend');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])->middleware('throttle:3,1,pw_forgot')->name('password.email');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->middleware('throttle:5,1,pw_reset')->name('password.update');
    Route::post('/reset-password/resend', [ForgotPasswordController::class, 'resendOtp'])->middleware('throttle:3,1,pw_resend')->name('password.resend');

    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Penyewa (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/venues/{venue:slug}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/venues/{venue:slug}/book', [BookingController::class, 'store'])->name('bookings.store');

    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('bookings.index');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::match(['put', 'patch'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/bookings/{booking:booking_code}', [BookingController::class, 'show'])->name('bookings.show');
    Route::get('/bookings/{booking:booking_code}/receipt', [BookingController::class, 'receipt'])->name('bookings.receipt');
    Route::post('/bookings/{booking:booking_code}/resend-email', [BookingController::class, 'resendEmail'])
        ->middleware('throttle:3,1,booking_email')
        ->name('bookings.resend-email');
    Route::post('/bookings/{booking:booking_code}/pay', [BookingController::class, 'confirmPayment'])->name('bookings.pay');
    Route::post('/bookings/{booking:booking_code}/pay-remaining', [BookingController::class, 'payRemaining'])->name('bookings.pay-remaining');
    Route::post('/bookings/{booking:booking_code}/reschedule', [BookingController::class, 'reschedule'])->name('bookings.reschedule');
    Route::post('/bookings/{booking:booking_code}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking:booking_code}/refund', [BookingController::class, 'requestRefund'])
        ->middleware('throttle:5,1,booking_refund')
        ->name('bookings.refund.request');
    Route::get('/bookings/{booking:booking_code}/refund-proof', [BookingController::class, 'refundProof'])
        ->name('bookings.refund-proof');
    Route::post('/bookings/{booking:booking_code}/review', [ReviewController::class, 'store'])->name('reviews.store');
});

// Admin (Wajib Login + Role Admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::match(['put', 'patch'], '/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/venues', [AdminVenueController::class, 'index'])->name('venues.index');
    Route::post('/venues', [AdminVenueController::class, 'store'])->name('venues.store');
    Route::match(['put', 'patch'], '/venues/{venue}', [AdminVenueController::class, 'update'])->name('venues.update');
    Route::delete('/venues/{venue}', [AdminVenueController::class, 'destroy'])->name('venues.destroy');

    Route::post('/venues/{venue}/courts', [AdminCourtController::class, 'store'])->name('courts.store');
    Route::match(['put', 'patch'], '/courts/{court}', [AdminCourtController::class, 'update'])->name('courts.update');
    Route::delete('/courts/{court}', [AdminCourtController::class, 'destroy'])->name('courts.destroy');

    Route::get('/schedules', [AdminScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/schedules/blocks', [AdminScheduleController::class, 'storeBlock'])->name('schedules.blocks.store');
    Route::delete('/schedules/blocks/{courtBlock}', [AdminScheduleController::class, 'destroyBlock'])->name('schedules.blocks.destroy');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::post('/bookings/{booking}/refund/approve', [AdminBookingController::class, 'approveRefund'])->name('bookings.refund.approve');
    Route::post('/bookings/{booking}/refund/reject', [AdminBookingController::class, 'rejectRefund'])->name('bookings.refund.reject');

    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/toggle', [AdminReviewController::class, 'toggleVisibility'])->name('reviews.toggle');

    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::patch('/customers/{user}/toggle', [AdminCustomerController::class, 'toggleStatus'])->name('customers.toggle');

    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [AdminNotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [AdminNotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::match(['put', 'patch'], '/settings', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::get('/reports/bookings/csv', [AdminReportController::class, 'exportBookingsCsv'])->name('reports.bookings.csv');
});
