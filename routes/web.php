<?php

use Livewire\Livewire;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Admin\PackageController;  
use App\Http\Controllers\Admin\FeatureController;  
// Client Controllers
use App\Http\Controllers\Client\BillingController;
use App\Http\Controllers\Client\OrderController;
use App\Http\Controllers\Client\SubscriptionController;
use App\Http\Controllers\Client\CheckoutController;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Authentication Routes
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/login', function () {
    if(auth()->check()) {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.packages');
        }

        if ($user->role === 'client') {
            return redirect()->route('billing');
        }
    }
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes for Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/packages', [PackageController::class, 'index'])->name('admin.packages');
    Route::post('/admin/packages', [PackageController::class, 'store'])->name('packages.st re');
    Route::post('/admin/packages/update-features', [PackageController::class, 'updateFeatures'])->name('packages.updateFeatures');
    
    Route::post('/features', [FeatureController::class, 'store'])->name('features.store');
});

// Protected Routes for Client
Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.client.dashboard');
    })->name('client.dashboard');
    
    Route::get('/billing', [BillingController::class, 'index'])->name('billing');
    Route::get('/company-profile', function () {
        return view('dashboard.client.company-profile');
    })->name('company-profile');

    Route::post('/order/{packageId}', [OrderController::class, 'checkout'])->name('client.checkout');
    Route::post('/checkout/process/{packageId}', [OrderController::class, 'checkoutProcess'])->name('checkout.process');

});



