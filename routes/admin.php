<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    DashboardController,
    CategoryController,
    SubCategoryController,
    SizeController,
    ColorController,
    FittingController,
    ProductController,
    StockController,
    RoleController,
    SettingController,
    UserController,
    ProfileController,
};

use App\Http\Controllers\Auth\AuthenticatedSessionController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
// Route::get('password', [PasswordController::class, 'index'])->name('password.index');
// Route::put('password', [PasswordController::class, 'update'])->name('password.update');

Route::get('dashboard',[DashboardController::class,'index'])->name('dashboard');

Route::group(['prefix' => 'role-management'], function () {
    Route::resource('role', RoleController::class)->except('show');
    // Route::get('permission', PermissionController::class)->name('permission.index');
    Route::resource('user', UserController::class);
});

Route::resource('product', ProductController::class);
Route::resource('category', CategoryController::class);
Route::resource('subcategory', SubCategoryController::class);
Route::resource('size', SizeController::class);
Route::resource('color', ColorController::class);
Route::resource('stock', StockController::class);
Route::resource('fitting', FittingController::class);

Route::get('admin/stock/create/search', [StockController::class,'search_product_stock'])->name('search_product');

Route::group(['prefix' => '', 'as' => 'setting.', 'controller' => SettingController::class], function () {
    Route::get('setting', 'setting')->name('setting');
    Route::put('setting', 'settingUpdate');
    Route::get('logo-icon', 'logoIcon')->name('logo.icon');
    Route::put('logo-icon', 'logoIconUpdate');
});


// Route::singleton('profile', ProfileController::class);
Route::singleton('profile', ProfileController::class);
Route::get('/password',[ProfileController::class,'password'])->name('profile.passsword');
