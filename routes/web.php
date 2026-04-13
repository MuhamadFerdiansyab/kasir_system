<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PurchaseController as AdminPurchaseController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Officer\MemberController as OfficerMemberController;
use App\Http\Controllers\Officer\ProductController as OfficerProductController;
use App\Http\Controllers\Officer\PurchaseController as OfficerPurchaseController;
use Illuminate\Support\Facades\Route;

// Landing page
Route::get('/', function () {
    return view('landing.index');
})->name('landing');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('purchases/export', [AdminPurchaseController::class, 'export'])
            ->name('purchases.export');
        Route::resource('products', AdminProductController::class);
        Route::post('products/{product}/update-stock', [AdminProductController::class, 'updateStock'])
            ->name('products.update-stock');

        Route::resource('purchases', AdminPurchaseController::class)->only(['index', 'show']);

        Route::resource('users', UserController::class);
    });

    // Officer routesa
    Route::middleware('officer')->prefix('officer')->name('officer.')->group(function () {
        Route::resource('products', OfficerProductController::class)->only(['index']);
        Route::get('members/create', [OfficerMemberController::class, 'create'])
            ->name('members.create');
        Route::post('members', [OfficerMemberController::class, 'store'])
            ->name('members.store');

        Route::get('purchases/export', [OfficerPurchaseController::class, 'export'])
            ->name('purchases.export');
        Route::get('purchases/member-info', [OfficerPurchaseController::class, 'memberInfo'])
            ->name('purchases.member-info');
        Route::post('purchases/member-info', [OfficerPurchaseController::class, 'processPoints'])
            ->name('purchases.member-info.process');
        Route::resource('purchases', OfficerPurchaseController::class);
        Route::post('purchases/{purchase}/confirm', [OfficerPurchaseController::class, 'confirm'])
            ->name('purchases.confirm');
    });
});

// Include auth routes (login, register, dll)
require __DIR__ . '/auth.php';