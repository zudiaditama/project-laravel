<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Citizen\ComplaintController;
use App\Http\Controllers\Citizen\ProfileController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Citizen routes
Route::middleware(['auth', 'citizen'])->prefix('citizen')->name('citizen.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [ComplaintController::class, 'dashboard'])->name('dashboard');

    // Complaints
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
    Route::get('/complaints/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');
    Route::get('/complaints/{complaint}/edit', [ComplaintController::class, 'edit'])->name('complaints.edit');
    Route::patch('/complaints/{complaint}', [ComplaintController::class, 'update'])->name('complaints.update');
    Route::post('/complaints/{complaint}/cancel', [ComplaintController::class, 'cancel'])->name('complaints.cancel');
    // Accept PATCH as well to be resilient against clients sending method override
    Route::patch('/complaints/{complaint}/cancel', [ComplaintController::class, 'cancel']);
    Route::delete('/complaints/media/{media}', [ComplaintController::class, 'deleteMedia'])->name('complaints.delete-media');
    Route::post('/complaints/{complaint}/comments', [ComplaintController::class, 'addComment'])->name('complaints.add-comment');

    // Notifications
    Route::post('/notifications/mark-read', [ComplaintController::class, 'markNotificationsRead'])->name('notifications.mark-read');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class, 'editPassword'])->name('profile.edit-password');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    Route::get('/notifications', [ProfileController::class, 'notifications'])->name('notifications');
        Route::post('/notifications/{notification}/mark-read', [ProfileController::class, 'markNotificationRead'])->name('profile.mark-notification-read');
        Route::post('/notifications/mark-all-read', [ProfileController::class, 'markAllNotificationsRead'])->name('profile.mark-notifications-read');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminComplaintController::class, 'dashboard'])->name('dashboard');

    // Complaints
    Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::patch('/complaints/{complaint}/status', [AdminComplaintController::class, 'updateStatus'])->name('complaints.update-status');
    Route::patch('/complaints/{complaint}/assign', [AdminComplaintController::class, 'assign'])->name('complaints.assign');
    Route::post('/complaints/{complaint}/response', [AdminComplaintController::class, 'addResponse'])->name('complaints.add-response');
    Route::patch('/complaints/{complaint}/archive', [AdminComplaintController::class, 'archive'])->name('complaints.archive');
    Route::patch('/complaints/{complaint}/restore', [AdminComplaintController::class, 'restore'])->name('complaints.restore');

    // Export
    Route::get('/complaints/export/pdf', [AdminComplaintController::class, 'exportPDF'])->name('complaints.export-pdf');
    Route::get('/complaints/export/excel', [AdminComplaintController::class, 'exportExcel'])->name('complaints.export-excel');

    // Users (Citizens & Admins management)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
    Route::patch('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::patch('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

require __DIR__.'/auth.php';

