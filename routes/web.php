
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
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;

// Login Routes
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Welcome Page Preview
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome.preview');

// Home Page
Route::get('/', function () {
    if (session()->has('python_access_token')) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
});

// Protected POS Routes
Route::middleware('python.auth')->group(function () {

    Route::resource('categories', CategoryController::class)
        ->middlewareFor('index', 'python.permission:view_categories')
        ->middlewareFor('show', 'python.permission:view_categories')
        ->middlewareFor('create', 'python.permission:create_categories')
        ->middlewareFor('store', 'python.permission:create_categories')
        ->middlewareFor('edit', 'python.permission:edit_categories')
        ->middlewareFor('update', 'python.permission:edit_categories')
        ->middlewareFor('destroy', 'python.permission:delete_categories');
        
    Route::resource('products', ProductController::class)
        ->middlewareFor('index', 'python.permission:view_products')
        ->middlewareFor('show', 'python.permission:view_products')
        ->middlewareFor('create', 'python.permission:create_products')
        ->middlewareFor('store', 'python.permission:create_products')
        ->middlewareFor('edit', 'python.permission:edit_products')
        ->middlewareFor('update', 'python.permission:edit_products')
        ->middlewareFor('destroy', 'python.permission:delete_products');

    Route::resource('customers', CustomerController::class)
        ->middlewareFor('index', 'python.permission:view_customers')
        ->middlewareFor('show', 'python.permission:view_customers')
        ->middlewareFor('create', 'python.permission:create_customers')
        ->middlewareFor('store', 'python.permission:create_customers')
        ->middlewareFor('edit', 'python.permission:edit_customers')
        ->middlewareFor('update', 'python.permission:edit_customers')
        ->middlewareFor('destroy', 'python.permission:delete_customers');

    Route::resource('suppliers', SupplierController::class)
        ->middlewareFor('index', 'python.permission:view_suppliers')
        ->middlewareFor('show', 'python.permission:view_suppliers')
        ->middlewareFor('create', 'python.permission:create_suppliers')
        ->middlewareFor('store', 'python.permission:create_suppliers')
        ->middlewareFor('edit', 'python.permission:edit_suppliers')
        ->middlewareFor('update', 'python.permission:edit_suppliers')
        ->middlewareFor('destroy', 'python.permission:delete_suppliers');

    Route::resource('purchases', PurchaseController::class)
        ->middlewareFor('index', 'python.permission:view_purchases')
        ->middlewareFor('show', 'python.permission:view_purchases')
        ->middlewareFor('create', 'python.permission:create_purchases')
        ->middlewareFor('store', 'python.permission:create_purchases');

    Route::resource('sales', SaleController::class)
        ->middlewareFor('index', 'python.permission:view_sales')
        ->middlewareFor('show', 'python.permission:view_sales')
        ->middlewareFor('create', 'python.permission:create_sales')
        ->middlewareFor('store', 'python.permission:create_sales')
        ->middlewareFor('destroy', 'python.permission:cancel_sales');

    Route::get('/customer-payments', [CustomerPaymentController::class, 'index'])
        ->middleware('python.permission:view_payments')
        ->name('customer-payments.index');

    Route::get('/customer-payments/create', [CustomerPaymentController::class, 'create'])
        ->middleware('python.permission:create_payments')
        ->name('customer-payments.create');

    Route::post('/customer-payments', [CustomerPaymentController::class, 'store'])
        ->middleware('python.permission:create_payments')
        ->name('customer-payments.store');

    Route::resource('expenses', ExpenseController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->middlewareFor('index', 'python.permission:view_expenses')
        ->middlewareFor('show', 'python.permission:view_expenses')
        ->middlewareFor('create', 'python.permission:create_expenses')
        ->middlewareFor('store', 'python.permission:create_expenses');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('python.permission:view_dashboard')
        ->name('dashboard');

    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('python.permission:view_reports')
        ->name('reports.index');

    Route::get('/reports/export', [ReportController::class, 'export'])
        ->middleware('python.permission:export_reports')
        ->name('reports.export');

        // User Management Routes
    Route::resource('users', UserController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->middlewareFor('index', 'python.permission:view_users')
        ->middlewareFor('create', 'python.permission:create_users')
        ->middlewareFor('store', 'python.permission:create_users')
        ->middlewareFor('edit', 'python.permission:edit_users')
        ->middlewareFor('update', 'python.permission:edit_users')
        ->middlewareFor('destroy', 'python.permission:delete_users');

        // Role Management Routes
    Route::resource('roles', RoleController::class)
        ->except(['show'])
        ->middleware('python.permission:manage_roles');

    // Role Permission Management
    Route::get(
        '/roles/{role}/permissions',
        [RoleController::class, 'permissions']
    )->name('roles.permissions')
    ->middleware('python.permission:manage_roles');

    Route::put(
        '/roles/{role}/permissions',
        [RoleController::class, 'updatePermissions']
    )->name('roles.permissions.update')
    ->middleware('python.permission:manage_roles');

    // Permission Management Routes
    Route::get('/permissions', [PermissionController::class, 'index'])
        ->name('permissions.index')
        ->middleware('python.permission:manage_permissions');

    // Permission Create Routes
    Route::get('/permissions/create', [PermissionController::class, 'create'])
        ->name('permissions.create')
        ->middleware('python.permission:manage_permissions');

    Route::post('/permissions', [PermissionController::class, 'store'])
        ->name('permissions.store')
        ->middleware('python.permission:manage_permissions');

    // Permission Edit Routes
    Route::get(
        '/permissions/{permission}/edit',
        [PermissionController::class, 'edit']
    )->name('permissions.edit')
    ->middleware('python.permission:manage_permissions');

    Route::put(
        '/permissions/{permission}',
        [PermissionController::class, 'update']
    )->name('permissions.update')
    ->middleware('python.permission:manage_permissions');

    // Permission Delete Route
    Route::delete(
        '/permissions/{permission}',
        [PermissionController::class, 'destroy']
    )->name('permissions.destroy')
    ->middleware('python.permission:manage_permissions');


});
