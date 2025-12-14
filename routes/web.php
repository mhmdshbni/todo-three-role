<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\LogController;

use App\Http\Controllers\ManagerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerTodoController;
use App\Http\Controllers\ManagerUserController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| DEFAULT LARAVEL DASHBOARD (tidak dipakai user role)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| PROFILE (semua role dapat akses)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

    Route::get('/todos', [UserController::class, 'index'])->name('todos.index');
    Route::get('/todos/create', [UserController::class, 'create'])->name('todos.create');
    Route::post('/todos', [UserController::class, 'store'])->name('todos.store');
    Route::get('/todos/{id}', [UserController::class, 'show'])->name('todos.show');
    Route::get('/todos/{id}/edit', [UserController::class, 'edit'])->name('todos.edit');
    Route::put('/todos/{id}', [UserController::class, 'update'])->name('todos.update');
    Route::delete('/todos/{id}', [UserController::class, 'destroy'])->name('todos.destroy');
});


/*
|--------------------------------------------------------------------------
| MANAGER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

    Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('dashboard');

    Route::get('/todos', [ManagerTodoController::class, 'index'])->name('todos.index');
    Route::get('/todos/{id}', [ManagerTodoController::class, 'show'])->name('todos.show');

    Route::get('/users', [ManagerUserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}/todos', [ManagerUserController::class, 'userTodos'])->name('users.todos');

});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{id}', [AdminController::class, 'showUser'])->name('users.show');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    Route::get('/todos', [AdminController::class, 'todos'])->name('todos.index');
    Route::get('/todos/{id}', [AdminController::class, 'todoDetail'])->name('todos.show');
});


require __DIR__.'/auth.php';
