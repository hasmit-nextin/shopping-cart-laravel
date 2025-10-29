<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Admin\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/', [\App\Http\Controllers\FrontendController::class, 'home'])->name('home');


Route::get('/Register', [AuthController::class, 'showRegister']);
Route::post('/Register', [AuthController::class, 'register']);
Route::get('/VerifyOtpPage/{user_id}', [AuthController::class, 'showOtpPage']);
Route::post('/VerifyOtp', [AuthController::class, 'verifyOtp']);

Route::get('/Login', [AuthController::class, 'showLogin']);
Route::post('/Login', [AuthController::class, 'login']);
Route::get('/Login', [AuthController::class, 'showLogin'])->name('login');


Route::post('/Logout', [AuthController::class, 'logout']);

// Forgot Password
Route::get('/Forgot-password', [AuthController::class, 'showForgotPassword']);
Route::post('/Forgot-password', [AuthController::class, 'sendResetOtp']);
Route::get('/Reset-password/{user_id}', [AuthController::class, 'showResetPasswordPage']);
Route::post('/Reset-password', [AuthController::class, 'resetPassword']);


Route::get('/Dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::prefix('Admin')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('Admin.Dashboard');

    Route::get('/Users', [UserController::class, 'index']);
    Route::get('/Users/Create', [UserController::class, 'create']);
    Route::post('/Users/Store', [UserController::class, 'store']);
    Route::post('/Users/Update', [UserController::class, 'update']);
    Route::get('/Users/Edit/{id}', [UserController::class, 'edit']);
    Route::post('/Users/Delete', [UserController::class, 'delete']);
    Route::post('/Users/ToggleStatus', [UserController::class, 'toggleStatus']);


    // Category Routes
    Route::get('/Categories', [CategoryController::class, 'index']);
    Route::get('/Categories/Add', [CategoryController::class, 'create']);
    Route::post('/Categories/Store', [CategoryController::class, 'store']);
    Route::get('/Categories/Edit/{id}', [CategoryController::class, 'edit']);
    Route::post('/Categories/Update/{id}', [CategoryController::class, 'update']);
    Route::get('/Categories/Delete/{id}', [CategoryController::class, 'destroy']);


    // Subcategory Routes
        Route::get('/Subcategories', [SubcategoryController::class, 'index']);
        Route::get('/Subcategories/Add', [SubcategoryController::class, 'create']);
        Route::post('/Subcategories/Store', [SubcategoryController::class, 'store']);
        Route::get('/Subcategories/Edit/{id}', [SubcategoryController::class, 'edit']);
        Route::post('/Subcategories/Update/{id}', [SubcategoryController::class, 'update']);
        Route::get('/Subcategories/Delete/{id}', [SubcategoryController::class, 'destroy']);

        Route::get('/Products', [ProductController::class, 'index']);
        Route::get('/Products/Add', [ProductController::class, 'create']);
        Route::post('/Products/Store', [ProductController::class, 'store']);
        Route::get('/Products/Edit/{id}', [ProductController::class, 'edit']);
        Route::post('/Products/Update/{id}', [ProductController::class, 'update']);
        Route::get('/Products/Delete/{id}', [ProductController::class, 'destroy']);


});



Route::get('/about', [\App\Http\Controllers\FrontendController::class, 'about'])->name('about');
// Route::get('/home', [\App\Http\Controllers\FrontendController::class, 'home'])->name('home');
Route::get('/product', [\App\Http\Controllers\FrontendController::class, 'product'])->name('product');
Route::get('/contact', [\App\Http\Controllers\FrontendController::class, 'contact'])->name('contact');
Route::get('/features', [\App\Http\Controllers\FrontendController::class, 'features'])->name('features');
