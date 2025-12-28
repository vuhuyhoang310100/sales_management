<?php

use App\Http\Controllers\ProductController;
use Modules\Authorization\Http\Controllers\PermissionController as ModulePermissionController;
use Modules\Authorization\Http\Controllers\RoleController as ModuleRoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
	return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
	Route::get('dashboard', function () {
		return Inertia::render('dashboard');
	})->name('dashboard');

	Route::prefix('users')->group(function () {
		// Add your users routes here
		Route::get('/', [UserController::class, 'index'])->name('users.index')->can('view_users');
		Route::post('/', [UserController::class, 'store'])->name('users.store')->can('create_users');
		Route::get('/create', [UserController::class, 'create'])->name('users.create')->can('create_users');
		Route::get('/{user}', [UserController::class, 'show'])->name('users.show')->can('view_users');
		Route::get('/{user}/edit', [UserController::class, 'edit'])->name('users.edit')->can('edit_users');
		Route::put('/{user}', [UserController::class, 'update'])->name('users.update')->can('edit_users');
		Route::delete('/{user}', [UserController::class, 'destroy'])->name('users.destroy')->can('delete_users');
		// Add your settings routes here
	});

	Route::prefix('categories')->group(function () {
		// Add your categories routes here
		Route::get('/', [CategoryController::class, 'index'])->name('categories.index')->can('view_categories');
		Route::post('/', [CategoryController::class, 'store'])->name('categories.store')->can('create_categories');
		Route::get('/create', [CategoryController::class, 'create'])->name('categories.create')->can('create_categories');
		Route::get('/{category}', [CategoryController::class, 'show'])->name('categories.show')->can('view_categories');
		Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit')->can('edit_categories');
		Route::put('/{category}', [CategoryController::class, 'update'])->name('categories.update')->can('edit_categories');
		Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy')->can('delete_categories');
	});

	Route::prefix('products')->group(function () {
		// Add your products routes here
		Route::get('/', [ProductController::class, 'index'])->name('products.index')->can('view_products');
		Route::post('/', [ProductController::class, 'store'])->name('products.store')->can('create_products');
		Route::get('/create', [ProductController::class, 'create'])->name('products.create')->can('create_products');
		Route::get('/{product}', [ProductController::class, 'show'])->name('products.show')->can('view_products');
		Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('products.edit')->can('edit_products');
		Route::put('/{product}', [ProductController::class, 'update'])->name('products.update')->can('edit_products');
		Route::delete('/{product}', [ProductController::class, 'destroy'])->name('products.destroy')->can('delete_products');
		// Add your settings routes here
	});
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
