<?php

use Illuminate\Support\Facades\App;
use Illuminate\Types\Relations\Role;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;



Route::get('/', function () {
    return view('welcome');
});

Route::get("lang/{lang}",function ($lang) {
    Session::put("locale",$lang);
    App::setLocale($lang);
    return redirect()->back();
});

   Route::get('/paypal/success', [PayPalController::class, 'successTransaction'])->name('paypal.success');
Route::get('/paypal/cancel', [PayPalController::class, 'cancelTransaction'])->name('paypal.cancel');

Route::middleware([
    'auth:sanctum',
    'role:admin',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [DashboardController::class,'index',])->name('dashboard');
    Route::resource("categories",CategoryController::class);
    Route::resource("product",ProductController::class);
    Route::resource("order",OrderController::class)->only(["index","destroy"]);
 
  
});
