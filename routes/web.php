<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InternshipApplicationController;
use App\Http\Controllers\AdminApplicationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $applications = Auth::user()->internshipApplications()->latest()->get();
    return view('dashboard', compact('applications'));
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Internship Applications Routes (Pelajar)
    Route::get('/applications', [InternshipApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/create', [InternshipApplicationController::class, 'create'])->name('applications.create');
    Route::post('/applications', [InternshipApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{application}/edit', [InternshipApplicationController::class, 'edit'])->name('applications.edit');
    Route::put('/applications/{application}', [InternshipApplicationController::class, 'update'])->name('applications.update');
    Route::delete('/applications/{application}', [InternshipApplicationController::class, 'destroy'])->name('applications.destroy');

    // Admin Routes
    Route::prefix('admin')->group(function () {
        Route::get('/applications', [AdminApplicationController::class, 'index'])->name('admin.applications');
        Route::patch('/applications/{application}/approve', [AdminApplicationController::class, 'approve'])->name('admin.approve');
        Route::patch('/applications/{application}/reject', [AdminApplicationController::class, 'reject'])->name('admin.reject');
        Route::get('/history', [AdminApplicationController::class, 'history'])->name('admin.history');
    });
});

require __DIR__.'/auth.php';