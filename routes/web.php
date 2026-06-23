<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'storeContact'])->name('contact.store');

Route::get('/shop', [ProductController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::get('/product/quickview/{id}', [ProductController::class, 'quickView'])->name('product.quickview');
Route::post('/product/{id}/review', [ProductController::class, 'storeReview'])->name('product.review.store');

/*
|--------------------------------------------------------------------------
| Shopping Cart Routes
|--------------------------------------------------------------------------
*/
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

/*
|--------------------------------------------------------------------------
| Checkout Routes
|--------------------------------------------------------------------------
*/
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->name('checkout.place');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Customer Routes (Protected by Auth and Customer Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerController::class, 'index'])->name('customer.dashboard');
    Route::get('/customer/orders', [CustomerController::class, 'orders'])->name('customer.orders');
    Route::get('/customer/orders/{id}', [CustomerController::class, 'orderDetail'])->name('customer.order_detail');
    Route::post('/customer/profile/update', [CustomerController::class, 'updateProfile'])->name('customer.profile.update');
    
    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{id}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist/move/{id}', [WishlistController::class, 'moveToCart'])->name('wishlist.move');
    Route::get('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected by Auth and Admin Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Categories CRUD
    Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/admin/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::post('/admin/categories/update/{id}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::get('/admin/categories/delete/{id}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');
    
    // Products CRUD
    Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
    Route::post('/admin/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::post('/admin/products/update/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::get('/admin/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    
    // Orders Management
    Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/admin/orders/status/{id}', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
    Route::get('/admin/orders/invoice/{id}', [AdminController::class, 'printInvoice'])->name('admin.orders.invoice');
    
    // Customers Management
    Route::get('/admin/customers', [AdminController::class, 'customers'])->name('admin.customers');
    Route::get('/admin/customers/edit/{id}', [AdminController::class, 'editCustomer'])->name('admin.customers.edit');
    Route::post('/admin/customers/update/{id}', [AdminController::class, 'updateCustomer'])->name('admin.customers.update');
    Route::get('/admin/customers/delete/{id}', [AdminController::class, 'deleteCustomer'])->name('admin.customers.delete');
    
    // Reports & Analytics
    Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/admin/reports/export/{type}', [AdminController::class, 'exportReportCSV'])->name('admin.reports.export');
    
    // Backups Utility
    Route::get('/admin/backups', [AdminController::class, 'backups'])->name('admin.backups');
    Route::get('/admin/backups/create', [AdminController::class, 'createBackup'])->name('admin.backups.create');
    Route::get('/admin/backups/download/{filename}', [AdminController::class, 'downloadBackup'])->name('admin.backups.download');
    Route::get('/admin/backups/delete/{filename}', [AdminController::class, 'deleteBackup'])->name('admin.backups.delete');
    Route::get('/admin/backups/restore/{filename}', [AdminController::class, 'restoreBackup'])->name('admin.backups.restore');
});
