<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Dashboard\BannerController;
use App\Http\Controllers\Dashboard\CashRegisterController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\DeliveryController;
use App\Http\Controllers\Dashboard\ExpenseCategoryController;
use App\Http\Controllers\Dashboard\HotelController;
use App\Http\Controllers\Dashboard\HotelModeratorController;
use App\Http\Controllers\Dashboard\HotelProductController;
use App\Http\Controllers\Dashboard\HotelRoomUserController;
use App\Http\Controllers\Dashboard\HotelServiceController;
use App\Http\Controllers\Dashboard\OpenStockController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\PaymentAccountController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\PurchaseController;
use App\Http\Controllers\Dashboard\SearchController;
use App\Http\Controllers\Dashboard\ServiceCategoryController;
use App\Http\Controllers\Dashboard\ServiceController;
use App\Http\Controllers\Dashboard\StockAdjustmentController;
use App\Http\Controllers\Dashboard\StockController;
use App\Http\Controllers\Dashboard\TransactionController;
use App\Http\Controllers\Dashboard\VariationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('dashboard')
    ->name('dashboard.')->group(function () {

        Route::get('profile', [ProfileController::class, 'show'])->name('profile');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
        Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

        Route::resource('categories', CategoryController::class)
            ->names('categories');

        Route::resource('banners', BannerController::class)
            ->names('banners');

        Route::resource('expense-categories', ExpenseCategoryController::class)
            ->names('expense-categories');

        Route::resource('transactions', TransactionController::class)
            ->names('transactions');

        Route::get('cash-registers', [CashRegisterController::class, 'index'])->name('cash-registers.index');

        Route::get('purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
        Route::post('purchases', [PurchaseController::class, 'store'])->name('purchases.store');
        Route::get('purchases/products-search', [PurchaseController::class, 'searchProducts'])
            ->name('purchases.products-search');
        Route::get('purchases/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');
        Route::get('purchases', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');

        Route::resource('service-categories', ServiceCategoryController::class)
            ->names('service-categories');

        Route::resource('services', ServiceController::class)
            ->names('services');

        Route::delete('services/{service}/images/{image}', [ServiceController::class, 'detachImage'])
            ->name('services.images.destroy');

        Route::resource('products', ProductController::class)->names('products');
        Route::delete('products/{product}/images/{image}', [ProductController::class, 'detachImage'])
            ->name('products.images.destroy');

        Route::resource('variations', VariationController::class)
            ->names('variations');

        Route::get('stock-adjustments', [StockAdjustmentController::class, 'index'])->name('stock-adjustments.index');
        Route::get('stock-adjustments/create', [StockAdjustmentController::class, 'create'])->name('stock-adjustments.create');
        Route::post('stock-adjustments', [StockAdjustmentController::class, 'store'])->name('stock-adjustments.store');

        Route::get('stocks', [StockController::class, 'index'])->name('stocks.index');
        Route::get('stocks/export', [StockController::class, 'exportView'])->name('stocks.export');
        Route::get('stocks/export/download', [StockController::class, 'exportDownload'])->name('stocks.export.download');

        Route::get('open-stocks', [OpenStockController::class, 'index'])->name('open-stocks.index');
        Route::get('open-stocks/import', [OpenStockController::class, 'import'])->name('open-stocks.import');
        Route::post('open-stocks/import', [OpenStockController::class, 'importStore'])->name('open-stocks.import.store');
        Route::get('open-stocks/import-template', [OpenStockController::class, 'downloadTemplate'])
            ->name('open-stocks.import-template');
        Route::get('open-stocks/{openStock}', [OpenStockController::class, 'show'])->name('open-stocks.show');

        Route::resource('hotels', HotelController::class)
            ->names('hotels');

        Route::get('hotel-products', [HotelProductController::class, 'index'])
            ->name('hotel-products.index');
        Route::put('hotel-products/{hotel}', [HotelProductController::class, 'update'])
            ->name('hotel-products.update');

        Route::get('hotel-services', [HotelServiceController::class, 'index'])
            ->name('hotel-services.index');
        Route::put('hotel-services/{hotel}', [HotelServiceController::class, 'update'])
            ->name('hotel-services.update');

        Route::resource('payment-accounts', PaymentAccountController::class)
            ->names('payment-accounts');

        Route::resource('hotel-moderators', HotelModeratorController::class)
            ->except(['show'])
            ->names('hotel-moderators');

        Route::resource('hotel-room-users', HotelRoomUserController::class)
            ->except(['show'])
            ->names('hotel-room-users');

        Route::resource('deliveries', DeliveryController::class)
            ->except(['show'])
            ->names('deliveries')
            ->parameters(['deliveries' => 'delivery']);

        Route::get('search-items', [SearchController::class, 'searchItems'])
            ->middleware('throttle:60,1')
            ->name('search-items');

    });
