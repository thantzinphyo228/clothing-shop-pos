<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('categories', CategoryController::class);

Route::resource('products', ProductController::class);

Route::resource('customers', CustomerController::class);

Route::resource('suppliers', SupplierController::class);

Route::resource('purchases', PurchaseController::class);

Route::resource('sales', SaleController::class);

Route::get('/customer-payments', [CustomerPaymentController::class, 'index'])
    ->name('customer-payments.index');

Route::get('/customer-payments/create', [CustomerPaymentController::class, 'create'])
    ->name('customer-payments.create');

Route::post('/customer-payments', [CustomerPaymentController::class, 'store'])
    ->name('customer-payments.store');

Route::resource('expenses', ExpenseController::class)
    ->only(['index', 'create', 'store', 'show']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');

Route::get('/reports/export', [ReportController::class, 'export'])
    ->name('reports.export');