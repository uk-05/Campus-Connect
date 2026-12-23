<?php

use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\ComplaintController as StudentComplaintController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->dashboardRoute());
    }

    $departments = Department::withCount('categories')->orderBy('department_name')->get();

    return view('welcome', compact('departments'));
})->name('home');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Common Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Notifications
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    // Authorized Attachment Access
    Route::get('/complaints/{complaint}/attachment/download', [AttachmentController::class, 'download'])
        ->name('complaints.attachment.download');
    Route::get('/complaints/{complaint}/attachment/preview', [AttachmentController::class, 'preview'])
        ->name('complaints.attachment.preview');
});

// Student Routes
Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', [StudentComplaintController::class, 'dashboard'])->name('dashboard');
        Route::get('/complaints', [StudentComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/create', [StudentComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [StudentComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/{complaint}', [StudentComplaintController::class, 'show'])->name('complaints.show');
    });

// Departmental Administrator Routes
Route::middleware(['auth', 'role:dept_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminComplaintController::class, 'dashboard'])->name('dashboard');
        Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
        Route::patch('/complaints/{complaint}/status', [AdminComplaintController::class, 'updateStatus'])->name('complaints.status');
        Route::post('/complaints/{complaint}/responses', [AdminComplaintController::class, 'storeResponse'])->name('complaints.responses');
        Route::get('/analytics', [AdminComplaintController::class, 'analytics'])->name('analytics');
    });

// Super Administrator Routes
Route::middleware(['auth', 'role:super_admin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/complaints', [SuperAdminDashboardController::class, 'complaints'])->name('complaints.index');
        Route::get('/complaints/{complaint}', [SuperAdminDashboardController::class, 'showComplaint'])->name('complaints.show');
        Route::patch('/complaints/{complaint}/status', [SuperAdminDashboardController::class, 'updateStatus'])->name('complaints.status');
        Route::post('/complaints/{complaint}/responses', [SuperAdminDashboardController::class, 'storeResponse'])->name('complaints.responses');
        Route::get('/departments', [SuperAdminDashboardController::class, 'departments'])->name('departments.index');
        Route::get('/analytics', [SuperAdminDashboardController::class, 'analytics'])->name('analytics');
    });
