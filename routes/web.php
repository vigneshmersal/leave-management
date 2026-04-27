<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('admin.dashboard'));

// Employee Routes
Route::resource('employees', EmployeeController::class);

// Leave Request Routes
Route::resource('leaves', LeaveRequestController::class)->except(['edit', 'update']);

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/',        [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/leaves',  [AdminController::class, 'leaves'])->name('leaves');
    Route::patch('/leaves/{leave}/approve', [AdminController::class, 'approve'])->name('leaves.approve');
    Route::patch('/leaves/{leave}/reject',  [AdminController::class, 'reject'])->name('leaves.reject');
});
