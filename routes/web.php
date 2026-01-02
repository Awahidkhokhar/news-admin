<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\LoginController;

use App\Http\Controllers\News\CreateNewsController;
use App\Http\Controllers\News\ViewNewsController;
use App\Http\Middleware\PermissionMiddleware;
use App\Http\Middleware\ReporterMiddleware;
use App\Http\Middleware\LoginMiddleware;
use GuzzleHttp\Middleware;

Route::get('/send-user-mail/{id}', [MailController::class, 'sendUserInfoMail']);

Route::prefix('admin')->middleware([LoginMiddleware::class, PermissionMiddleware::class])->group(function () {
    Route::get('/news/view', [NewsController::class, 'viewTable'])->name('news.view');
    Route::post('/news/store', [NewsController::class, 'store'])->name('news.store');
   Route::post('/admin/news/{id}/toggle-status', [NewsController::class, 'toggleStatus'])
    ->name('news.toggle');

    Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::get('/news/{id}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::post('/news/{id}/update', [NewsController::class, 'update'])->name('news.update');
    
    Route::delete('/news/{id}/delete', [NewsController::class, 'delete'])->name('news.delete');


    Route::get('/categories/add', [CategoryController::class, 'create'])
        ->name('categories.add');
    Route::post('/categories/store', [CategoryController::class, 'store'])
        ->name('categories.store');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::post('/categories/{id}/update', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/delete/{id}', [CategoryController::class, 'delete'])->name('categories.delete');


    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}/update', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('delete');
    });

});

Route::get('admin/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware([LoginMiddleware::class,PermissionMiddleware::class]);
Route::get('/admin/news/{code}/{status?}', [DashboardController::class, 'showNewsByStatus'])
    ->name('admin.news.by.status');

Route::get('admin/categories/list', [CategoryController::class, 'getAllCategories'])->name('categories')->middleware([LoginMiddleware::class,PermissionMiddleware::class]);

Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store')->middleware([LoginMiddleware::class,PermissionMiddleware::class]);


Route::get('admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [LoginController::class, 'login'])->name('admin.login.post');


// -----------------------------------------------
// Logout route
// -----------------------------------------------
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');


Route::prefix('reporter/news')->name('reporter.news.')->middleware([LoginMiddleware::class, ReporterMiddleware::class])->group(function () {
    Route::get('list', [ViewNewsController::class, 'index'])->name('list');
    Route::get('active', [ViewNewsController::class, 'active'])->name('active');
    Route::get('pending', [ViewNewsController::class, 'pending'])->name('pending');
    Route::get('draft', [ViewNewsController::class, 'draft'])->name('draft');
    Route::get('create', [CreateNewsController::class, 'create'])->name('create');
    Route::post('create', [CreateNewsController::class, 'store'])->name('store');

    Route::get('{id}/edit', [CreateNewsController::class, 'edit'])->name('edit');
    Route::post('{id}/edit', [CreateNewsController::class, 'update'])->name('update');
    
});

// AuthController 
// ViewNewsController -> index
// CreateNewsController -> CreateNewsService
// UpdateNewsController -> UpdateNewsService
// DeleteNewsController 

// Route::get('admin/status-view', [AuthController::class, 'viewAuth'])->name('auth.view');

// Route::prefix('reporter/news/')->name('admin.news.')->group(function () {
//     Route::get('list', [AuthController::class, 'index'])->name('active1');
    
//     Route::get('create', [AuthController::class, 'create'])->name('active2');
//     Route::post('create', [AuthController::class, 'store'])->name('active5');
    
//     Route::delete('{newsId}/remove', [AuthController::class, 'edit'])->name('active5');
    
//     Route::get('{newsId}/edit', [AuthController::class, 'edit'])->name('active5');
//     Route::post('{newsId}/edit', [AuthController::class, 'update'])->name('active3');
   
//     Route::get('/active', [AuthController::class, 'activeNews'])->name('active');
//     Route::get('/pending', [AuthController::class, 'pendingNews'])->name('pending');
//     Route::get('/draft', [AuthController::class, 'draftNews'])->name('draft');
// });