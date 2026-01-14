<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PurchasingController;
use App\Http\Controllers\PurchasingItemController;
use App\Http\Controllers\CashieringController;
use App\Http\Controllers\CashieringItemController;
use App\Http\Controllers\ReportController;
use App\Models\Product;

//Brands
Route::post('/brands', [BrandController::class, 'store'])->name('brands.store');
Route::get('/listbrands', [BrandController::class, 'index'])->name('brands.index');
Route::get('brands/{id}/edit', [BrandController::class, 'edit'])->name('brands.edit');
Route::put('brands/{id}', [BrandController::class, 'update'])->name('brands.update');
Route::patch('/brands/{id}/deactivate', [BrandController::class, 'deactivate'])->name('brands.deactivate');
Route::patch('/brands/{id}/activate', [BrandController::class, 'activate'])->name('brands.activate');
Route::delete('brands/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');
//Category
Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
Route::get('/listcategory', [CategoryController::class, 'index'])->name('category.index');
Route::get('category/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
Route::put('category/{id}', [CategoryController::class, 'update'])->name('category.update');
Route::patch('/category/{id}/deactivate', [CategoryController::class, 'deactivate'])->name('category.deactivate');
Route::patch('/category/{id}/activate', [CategoryController::class, 'activate'])->name('category.activate');
Route::delete('category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
//Product
Route::post('/product', [ProductController::class, 'store'])->name('product.store');
Route::get('/listproduct', [ProductController::class, 'index'])->name('product.index');
Route::get('product/add', [ProductController::class, 'add'])->name('product.add');
Route::get('product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
Route::put('product/{id}', [ProductController::class, 'update'])->name('product.update');
Route::patch('/product/{id}/deactivate', [ProductController::class, 'deactivate'])->name('product.deactivate');
Route::patch('/product/{id}/activate', [ProductController::class, 'activate'])->name('product.activate');
Route::delete('product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
//Service
Route::post('/service', [ServiceController::class, 'store'])->name('service.store');
Route::get('/listservice', [ServiceController::class, 'index'])->name('service.index');
Route::get('service/{id}/edit', [ServiceController::class, 'edit'])->name('service.edit');
Route::put('service/{id}', [ServiceController::class, 'update'])->name('service.update');
Route::patch('/service/{id}/deactivate', [ServiceController::class, 'deactivate'])->name('service.deactivate');
Route::patch('/service/{id}/activate', [ServiceController::class, 'activate'])->name('service.activate');
Route::delete('service/{id}', [ServiceController::class, 'destroy'])->name('service.destroy');
//User
Route::post('/user', [UserController::class, 'store'])->name('users.store');
Route::get('/listuser', [UserController::class, 'index'])->name('users.index');

//Purchasing
Route::get('/addpurchasing', [PurchasingController::class, 'addPurchasing'])->name('purchasing.addpurchasing');
Route::get('/purchasing', [PurchasingController::class, 'index'])->name('purchasing.index');
Route::get('purchasing/{id}/edit', [PurchasingController::class, 'edit'])->name('purchasing.edit');
Route::get('/auto-add-purchasing', [PurchasingController::class, 'autoAdd'])->name('purchasing.autoAdd');
Route::post('/purchasing/change-status/{id}', [PurchasingController::class, 'changeStatus'])->name('purchasing.changeStatus');
//Purchasing Items
Route::get('/listpurchasingitem', [PurchasingItemController::class, 'index'])->name('purchasingitem.index');
Route::post('/addpurchasingitem', [PurchasingItemController::class, 'store'])->name('purchasingitem.store');
Route::get('/purchasingitem/{id}/edit', [PurchasingItemController::class, 'edit'])->name('purchasingitem.edit');
Route::put('purchasingitem/{id}', [PurchasingItemController::class, 'update'])->name('purchasingitem.update');
Route::delete('/purchasingitem/{id}', [PurchasingItemController::class, 'destroy'])->name('purchasingitem.destroy');

//Cashiering
Route::get('/cashiering', [CashieringController::class, 'index'])->name('cashiering.index');
Route::get('/auto-add-cashiering', [CashieringController::class, 'autoAdd'])->name('cashiering.autoAdd');
Route::get('cashiering/{id}/edit', [CashieringController::class, 'edit'])->name('cashiering.edit');
Route::post('/cashiering/payment/{id}', [CashieringController::class, 'payment'])->name('cashiering.payment');

//Cashiering Item
Route::get('/listcashieringitem', [CashieringItemController::class, 'index'])->name('cashieringitem.index');
Route::post('/addcashieringitem', [CashieringItemController::class, 'store'])->name('cashieringitem.store');
Route::get('/cashieringitem/{id}/edit', [CashieringItemController::class, 'edit'])->name('cashieringitem.edit');
Route::put('cashieringitem/{id}', [CashieringItemController::class, 'update'])->name('cashieringitem.update');
Route::delete('/cashieringitem/{id}', [CashieringItemController::class, 'destroy'])->name('cashieringitem.destroy');

//report-cashiering
Route::get('/reportcashiering', [ReportController::class, 'cashieringIndex'])->name('reportcontroller.cashieringIndex');
Route::get('/reportPurchasing', [ReportController::class, 'purchasingIndex'])->name('reportcontroller.purchasingIndex');
Route::get('/reportStock', [ReportController::class, 'stockIndex'])->name('reportcontroller.stockIndex');


//Nav
Route::get('/', function () {
    try {
        DB::connection()->getPdo();
        $message = "✅ Database connection successful!";
        $status = 'success';
    } catch (\Exception $e) {
        Log::error("Database Connection Error: " . $e->getMessage());
        $message = "❌ Database connection failed: " . $e->getMessage();
        $status = 'error';
    }

    return view('home', compact('message', 'status'));
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/masterdata', function () {
    return view('masterdata');
});

Route::get('/cashier', function () {
    return view('cashier');
});

Route::get('/report', function () {
    return view('report');
});

Route::get('/system', function () {
    return view('system');
});

Route::get('/adduser', function () {
    return view('system/user/adduser');
});


//try
Route::get('/search-products', function (Request $request) {
    $query = $request->query('query');
    if (!$query) {
        return response()->json([]);
    }

    $products = Product::where('name', 'LIKE', "%$query%")->get(['id', 'name']);
    return response()->json($products);
});