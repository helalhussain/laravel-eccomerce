<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[HomeController::class,'home'])->name('home.page');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::group(['prefix' => 'all-product', 'as' => 'product.', 'controller' => HomeController::class], function () {
    Route::get('/checkout','checkout');

});
Route::group(['prefix' => 'product', 'as' => 'product.', 'controller' => ProductController::class], function () {
    Route::get('/','index')->name('product.index');
    Route::get('/{id}','show')->name('product.view');
    Route::get('/checkout','checkout');
});
Route::group(['prefix' => 'cart', 'as' => '', 'controller' => CartController::class], function () {
    Route::get('/','index')->name('cart.index');
    Route::post('add-cart','add_cart')->name('cart.add');
    Route::delete('/{id}','destroy')->name('cart.destroy');
});


Route::group(['prefix' => 'wish', 'as' => '', 'controller' => WishController::class], function () {
    Route::get('/','index')->name('wish.index');
    Route::post('add-wish','add_wish')->name('wish.add');
    Route::delete('/wish/{id}','deleted')->name('wish.deleted');
});
// Route::resource('cart', CartController::class)->except('create','edit','show');

require __DIR__.'/auth.php';


