<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\PurchaseReturnController;
use App\Http\Controllers\Api\SaleReturnController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

// Language routes (public)
Route::prefix('languages')->group(function () {
    Route::get('/', [LanguageController::class, 'index']);
    Route::get('/{code}/translations', [LanguageController::class, 'translations']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Product Management Routes
    Route::prefix('products')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\ProductController::class, 'index']);
        Route::get('/form-data', [\App\Http\Controllers\Api\ProductController::class, 'formData']);
        Route::get('/{id}', [\App\Http\Controllers\Api\ProductController::class, 'show']);
        Route::post('/', [\App\Http\Controllers\Api\ProductController::class, 'store']);
        Route::put('/{id}', [\App\Http\Controllers\Api\ProductController::class, 'update']);
        Route::delete('/{id}', [\App\Http\Controllers\Api\ProductController::class, 'destroy']);
    });

    // Category Routes
    Route::prefix('categories')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\CategoryController::class, 'index']);
        Route::get('/{id}', [\App\Http\Controllers\Api\CategoryController::class, 'show']);
        Route::post('/', [\App\Http\Controllers\Api\CategoryController::class, 'store']);
        Route::put('/{id}', [\App\Http\Controllers\Api\CategoryController::class, 'update']);
        Route::delete('/{id}', [\App\Http\Controllers\Api\CategoryController::class, 'destroy']);
    });

    // Brand Routes
    Route::prefix('brands')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\BrandController::class, 'index']);
        Route::get('/{id}', [\App\Http\Controllers\Api\BrandController::class, 'show']);
        Route::post('/', [\App\Http\Controllers\Api\BrandController::class, 'store']);
        Route::put('/{id}', [\App\Http\Controllers\Api\BrandController::class, 'update']);
        Route::delete('/{id}', [\App\Http\Controllers\Api\BrandController::class, 'destroy']);
    });

    // Unit Routes
    Route::prefix('units')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\UnitController::class, 'index']);
        Route::get('/{id}', [\App\Http\Controllers\Api\UnitController::class, 'show']);
        Route::get('/{id}/sub-units', [\App\Http\Controllers\Api\UnitController::class, 'getSubUnits']);
        Route::post('/', [\App\Http\Controllers\Api\UnitController::class, 'store']);
        Route::put('/{id}', [\App\Http\Controllers\Api\UnitController::class, 'update']);
        Route::delete('/{id}', [\App\Http\Controllers\Api\UnitController::class, 'destroy']);
    });

    // User Management Routes
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::get('/roles', [UserController::class, 'getRoles']);
        Route::get('/{id}', [UserController::class, 'show']);
        Route::post('/', [UserController::class, 'store']);
        Route::put('/{id}', [UserController::class, 'update']);
        Route::delete('/{id}', [UserController::class, 'destroy']);
    });

    // Currency Routes
    Route::prefix('currencies')->group(function () {
        Route::get('/', [CurrencyController::class, 'index']);
        Route::get('/{id}', [CurrencyController::class, 'show']);
        Route::post('/', [CurrencyController::class, 'store']);
        Route::put('/{id}', [CurrencyController::class, 'update']);
        Route::delete('/{id}', [CurrencyController::class, 'destroy']);
    });

    // Warehouse Routes
    Route::prefix('warehouses')->group(function () {
        Route::get('/', [WarehouseController::class, 'index']);
        Route::get('/{id}', [WarehouseController::class, 'show']);
        Route::post('/', [WarehouseController::class, 'store']);
        Route::put('/{id}', [WarehouseController::class, 'update']);
        Route::delete('/{id}', [WarehouseController::class, 'destroy']);
    });

    // Payment Method Routes
    Route::prefix('payment-methods')->group(function () {
        Route::get('/', [PaymentMethodController::class, 'index']);
        Route::get('/{id}', [PaymentMethodController::class, 'show']);
        Route::post('/', [PaymentMethodController::class, 'store']);
        Route::put('/{id}', [PaymentMethodController::class, 'update']);
        Route::delete('/{id}', [PaymentMethodController::class, 'destroy']);
    });

    // Client Routes (Customers & Suppliers)
    Route::prefix('clients')->group(function () {
        Route::get('/', [ClientController::class, 'index']);
        Route::get('/customers', [ClientController::class, 'customers']);
        Route::get('/suppliers', [ClientController::class, 'suppliers']);
        Route::get('/{id}', [ClientController::class, 'show']);
        Route::post('/', [ClientController::class, 'store']);
        Route::put('/{id}', [ClientController::class, 'update']);
        Route::delete('/{id}', [ClientController::class, 'destroy']);
    });

    // Purchase Routes
    Route::prefix('purchases')->group(function () {
        Route::get('/', [PurchaseController::class, 'index']);
        Route::get('/form-data', [PurchaseController::class, 'formData']);
        Route::get('/{id}', [PurchaseController::class, 'show']);
        Route::post('/', [PurchaseController::class, 'store']);
        Route::put('/{id}', [PurchaseController::class, 'update']);
        Route::delete('/{id}', [PurchaseController::class, 'destroy']);
    });

    // Sale Routes
    Route::prefix('sales')->group(function () {
        Route::get('/', [SaleController::class, 'index']);
        Route::get('/form-data', [SaleController::class, 'formData']);
        Route::get('/{id}', [SaleController::class, 'show']);
        Route::post('/', [SaleController::class, 'store']);
        Route::put('/{id}', [SaleController::class, 'update']);
        Route::delete('/{id}', [SaleController::class, 'destroy']);
    });

    // Purchase Return Routes
    Route::prefix('purchase-returns')->group(function () {
        Route::get('/', [PurchaseReturnController::class, 'index']);
        Route::get('/form-data', [PurchaseReturnController::class, 'formData']);
        Route::get('/{id}', [PurchaseReturnController::class, 'show']);
        Route::post('/', [PurchaseReturnController::class, 'store']);
        Route::put('/{id}', [PurchaseReturnController::class, 'update']);
        Route::delete('/{id}', [PurchaseReturnController::class, 'destroy']);
    });

    // Sale Return Routes
    Route::prefix('sale-returns')->group(function () {
        Route::get('/', [SaleReturnController::class, 'index']);
        Route::get('/form-data', [SaleReturnController::class, 'formData']);
        Route::get('/{id}', [SaleReturnController::class, 'show']);
        Route::post('/', [SaleReturnController::class, 'store']);
        Route::put('/{id}', [SaleReturnController::class, 'update']);
        Route::delete('/{id}', [SaleReturnController::class, 'destroy']);
    });
});

