<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\PurchaseController;
use App\Http\Controllers\Web\UserController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes - all require authentication
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    
    // Products
    Route::get('/products', [ProductController::class, 'list'])->name('products_list');
    Route::get('/products/create', [ProductController::class, 'edit'])->name('products_create');
    Route::get('/products/edit/{id}', [ProductController::class, 'edit'])->name('products_edit');
    Route::post('/products/save/{id?}', [ProductController::class, 'save'])->name('products_save');
    Route::post('/products/delete/{id}', [ProductController::class, 'delete'])->name('products_delete');
    
    // Purchases
    Route::post('/purchase/{product}', [PurchaseController::class, 'purchaseProduct'])->name('purchase_product');
    Route::get('/my-purchases', [PurchaseController::class, 'myPurchases'])->name('my_purchases');
    
    // User management
    Route::get('/customers', [UserController::class, 'listCustomers'])->name('customers_list');
    Route::get('/employees/create', [UserController::class, 'createEmployee'])->name('create_employee');
    Route::post('/employees/save', [UserController::class, 'saveEmployee'])->name('save_employee');
    Route::get('/roles-permissions', [UserController::class, 'listRolesAndPermissions'])->name('roles_permissions');
});