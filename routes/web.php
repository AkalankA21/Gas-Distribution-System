<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/gas-types', [\App\Http\Controllers\GasTypeController::class, 'index'])->name('gas-types.index');
    Route::post('/gas-types', [\App\Http\Controllers\GasTypeController::class, 'store'])->name('gas-types.store');

    Route::get('/suppliers', [\App\Http\Controllers\SupplierController::class, 'index'])->name('suppliers.index');
    Route::post('/suppliers', [\App\Http\Controllers\SupplierController::class, 'store'])->name('suppliers.store');

    Route::get('/purchase-orders', [\App\Http\Controllers\PurchaseOrderController::class, 'index'])->name('purchase-orders.index');
    Route::get('/purchase-orders/create', [\App\Http\Controllers\PurchaseOrderController::class, 'create'])->name('purchase-orders.create');
    Route::post('/purchase-orders', [\App\Http\Controllers\PurchaseOrderController::class, 'store'])->name('purchase-orders.store');
    Route::get('/purchase-orders/{purchaseOrder}', [\App\Http\Controllers\PurchaseOrderController::class, 'show'])->name('purchase-orders.show');
    Route::post('/purchase-orders/{purchaseOrder}/approve', [\App\Http\Controllers\PurchaseOrderController::class, 'approve'])->name('purchase-orders.approve');
    Route::post('/purchase-orders/{purchaseOrder}/complete', [\App\Http\Controllers\PurchaseOrderController::class, 'complete'])->name('purchase-orders.complete');

    Route::get('/payments/create', [\App\Http\Controllers\SupplierPaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [\App\Http\Controllers\SupplierPaymentController::class, 'store'])->name('payments.store');

    Route::get('/grns/create', [\App\Http\Controllers\GoodsReceivedNoteController::class, 'create'])->name('grns.create');
    Route::post('/grns', [\App\Http\Controllers\GoodsReceivedNoteController::class, 'store'])->name('grns.store');

    Route::get('/customers', [\App\Http\Controllers\CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customers', [\App\Http\Controllers\CustomerController::class, 'store'])->name('customers.store');
    Route::post('/customers/category-prices', [\App\Http\Controllers\CustomerController::class, 'storeCategoryPrice'])->name('customers.category-prices.store');

    Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [\App\Http\Controllers\OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [\App\Http\Controllers\OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{order}/status', [\App\Http\Controllers\OrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/routes', [\App\Http\Controllers\DeliveryRouteController::class, 'index'])->name('routes.index');
    Route::post('/routes', [\App\Http\Controllers\DeliveryRouteController::class, 'store'])->name('routes.store');
    Route::post('/routes/{route}/status', [\App\Http\Controllers\DeliveryRouteController::class, 'updateStatus'])->name('routes.status');
});

require __DIR__.'/auth.php';
