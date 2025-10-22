<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::resource('categories', CategoryController::class);
Route::resource('posts', PostController::class);
Route::resource('tags', TagController::class);
Route::resource('permissions', PermissionController::class);
Route::resource('roles',RoleController::class);
Route::resource('users', UserController::class);


Route::get('/admin', function(){
    return view('admin.dashboard');
})->middleware('can:access dashboard')
->name('dashboard');

