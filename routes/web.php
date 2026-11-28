<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InstallationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated Application Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Products
    Route::get('/products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');
    Route::resource('products', ProductController::class);

    // 3. Categories
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

    // 4. Inventory
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');
        Route::post('/adjust', [InventoryController::class, 'adjust'])->name('adjust');
        Route::get('/damaged', [InventoryController::class, 'damaged'])->name('damaged');
        Route::post('/damaged', [InventoryController::class, 'storeDamaged'])->name('storeDamaged');
        Route::get('/movements', [InventoryController::class, 'movements'])->name('movements');
        Route::get('/export', [InventoryController::class, 'exportCsv'])->name('export');
    });

    // 5. Customers
    Route::post('/customers/{customer}/payment', [CustomerController::class, 'addPayment'])->name('customers.payment');
    Route::resource('customers', CustomerController::class);

    // 6. Suppliers
    Route::post('/suppliers/{supplier}/payment', [SupplierController::class, 'addPayment'])->name('suppliers.payment');
    Route::resource('suppliers', SupplierController::class);

    // 7. Purchases
    Route::post('/purchases/{purchase}/receive', [PurchaseController::class, 'receiveStock'])->name('purchases.receive');
    Route::post('/purchases/{purchase}/payment', [PurchaseController::class, 'addPayment'])->name('purchases.payment');
    Route::get('/purchases/{purchase}/print', [PurchaseController::class, 'print'])->name('purchases.print');
    Route::resource('purchases', PurchaseController::class);

    // 8. Sales & POS
    Route::get('/sales/pos', [SaleController::class, 'pos'])->name('sales.pos');
    Route::post('/sales/{sale}/payment', [SaleController::class, 'addPayment'])->name('sales.payment');
    Route::get('/sales/{sale}/print-invoice', [SaleController::class, 'printInvoice'])->name('sales.printInvoice');
    Route::get('/sales/{sale}/print-thermal', [SaleController::class, 'printThermal'])->name('sales.printThermal');
    Route::resource('sales', SaleController::class)->only(['index', 'store', 'show']);

    // 9. Quotations
    Route::post('/quotations/{quotation}/convert', [QuotationController::class, 'convertToSale'])->name('quotations.convert');
    Route::get('/quotations/{quotation}/print', [QuotationController::class, 'print'])->name('quotations.print');
    Route::post('/quotations/{quotation}/status', [QuotationController::class, 'updateStatus'])->name('quotations.status');
    Route::resource('quotations', QuotationController::class);

    // 10. Customer Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [CustomerOrderController::class, 'index'])->name('index');
        Route::get('/{order}', [CustomerOrderController::class, 'show'])->name('show');
        Route::post('/{order}/status', [CustomerOrderController::class, 'updateStatus'])->name('status');
    });

    // 11. Custom Furniture Orders
    Route::post('/custom-orders/{customOrder}/progress', [CustomOrderController::class, 'updateProgress'])->name('custom-orders.progress');
    Route::post('/custom-orders/{customOrder}/payment', [CustomOrderController::class, 'addPayment'])->name('custom-orders.payment');
    Route::resource('custom-orders', CustomOrderController::class);

    // 12. Deliveries
    Route::prefix('deliveries')->name('deliveries.')->group(function () {
        Route::get('/', [DeliveryController::class, 'index'])->name('index');
        Route::post('/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('status');
    });

    // 13. Installations
    Route::prefix('installations')->name('installations.')->group(function () {
        Route::get('/', [InstallationController::class, 'index'])->name('index');
        Route::post('/{installation}/status', [InstallationController::class, 'updateStatus'])->name('status');
    });

    // 14. Payments
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::post('/', [PaymentController::class, 'store'])->name('store');
        Route::get('/{payment}/print', [PaymentController::class, 'print'])->name('print');
    });

    // 15. Expenses
    Route::prefix('expenses')->name('expenses.')->group(function () {
        Route::get('/', [ExpenseController::class, 'index'])->name('index');
        Route::post('/', [ExpenseController::class, 'store'])->name('store');
        Route::post('/category', [ExpenseController::class, 'storeCategory'])->name('category');
        Route::delete('/{expense}', [ExpenseController::class, 'destroy'])->name('destroy');
    });

    // 16. Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export', [ReportController::class, 'exportCsv'])->name('export');
    });

    // 17. Users Management
    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);

    // 18. Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::post('/', [SettingController::class, 'update'])->name('update');
        Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
        Route::post('/profile', [AuthController::class, 'updateProfile'])->name('updateProfile');
        Route::post('/password', [AuthController::class, 'updatePassword'])->name('updatePassword');
    });
});
