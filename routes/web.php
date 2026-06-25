<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('category',[CategoryController::class,'index'])->name('category.index');


Route::middleware('guest:web')->group(function () {
    Route::get('login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminController::class, 'login']);
});

Route::middleware('auth:web')->group(function (){
    Route::get('admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('category',[CategoryController::class,'index'])->name('category.index');

});





