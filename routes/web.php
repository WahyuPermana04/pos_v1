<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\PermissionManagementController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockAdjustmentController;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');
});

Route::middleware(['auth','superadmin'])
    ->group(function(){
        Route::prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [RoleManagementController::class,'index'])->name('index');
            Route::get('/create', [RoleManagementController::class,'create'])->name('create');
            Route::post('/', [RoleManagementController::class,'store'])->name('store');
            Route::get('/{role}/edit', [RoleManagementController::class,'edit'])->name('edit');
            Route::put('/{role}', [RoleManagementController::class,'update'])->name('update');
            Route::get('{role}/permissions', [RoleManagementController::class, 'permissions'])->name('permissions');
            Route::post('{role}/permissions', [RoleManagementController::class, 'permissionsUpdate'])->name('permissions.update');
        });
        Route::prefix('permissions')->name('permissions.')->group(function () {
            Route::get('/', [PermissionManagementController::class, 'index'])->name('index');
            Route::get('/create', [PermissionManagementController::class, 'create'])->name('create');
            Route::post('/', [PermissionManagementController::class, 'store'])->name('store');
            Route::get('/{permission}/edit', [PermissionManagementController::class, 'edit'])->name('edit');
            Route::put('/{permission}', [PermissionManagementController::class, 'update'])->name('update');
        });
        Route::prefix('settings')->name('settings.')->group(function () {
            // future
        });
    });

Route::middleware(['auth'])
    ->group(function(){
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserManagementController::class, 'index'])
            ->middleware('permission:user.lihat')->name('index');
            Route::get('/create', [UserManagementController::class, 'create'])
            ->middleware('permission:user.tambah')->name('create');
            Route::post('/', [UserManagementController::class, 'store'])
            ->middleware('permission:user.tambah')->name('store');
            Route::get('/{user}/edit', [UserManagementController::class, 'edit'])
            ->middleware('permission:user.edit')->name('edit');
            Route::put('/{user}', [UserManagementController::class, 'update'])
            ->middleware('permission:user.edit')->name('update');
            Route::patch('/{user}/toggle', [UserManagementController::class, 'toggle'])
            ->middleware('permission:user.edit')->name('toggle');
        });

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->middleware('permission:produk.lihat')->name('index');
            Route::get('/create', [CategoryController::class, 'create'])->middleware('permission:produk.tambah')->name('create');
            Route::post('/', [CategoryController::class, 'store'])->middleware('permission:produk.tambah')->name('store');
            Route::get('/{category}/edit', [CategoryController::class, 'edit'])->middleware('permission:produk.edit')->name('edit');
            Route::put('/{category}', [CategoryController::class, 'update'])->middleware('permission:produk.edit')->name('update');
            Route::patch('/{category}/toggle', [CategoryController::class, 'toggle'])->middleware('permission:produk.edit')->name('toggle');
        });

        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->middleware('permission:produk.lihat')->name('index');
            Route::post('/', [ProductController::class, 'store'])->middleware('permission:produk.tambah')->name('store');
            Route::put('/{product}', [ProductController::class, 'update'])->middleware('permission:produk.edit')->name('update');
            Route::patch('/{product}/toggle', [ProductController::class, 'toggle'])->middleware('permission:produk.edit')->name('toggle');
        });

        Route::prefix('stok')->middleware('permission:stok.penyesuaian')->name('stok.')->group(function () {
            Route::get('/penyesuaian', [StockAdjustmentController::class, 'index'])->name('penyesuaian.index');
            Route::post('/penyesuaian', [StockAdjustmentController::class, 'store'])->name('penyesuaian.store');
        });

    });

