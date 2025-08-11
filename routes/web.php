<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;


//Guest Routes
Route::middleware('guest')->group(function () {
    //Register Routes
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register.form');
    Route::post('/register', [RegisterController::class, 'register'])->name('register');

    //Login Routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [LoginController::class, 'login'])->name('login');
});


//User Protected(Any logged in user can access them)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/list-projects', [ProjectController::class, 'userindex'])->name('all-projects-user');
    Route::get('/one-project/{id}', [ProjectController::class, 'oneProject'])->name('one-project');
    Route::post('/add-comment', [CommentController::class, 'create'])->name('add-comment');
    Route::post('/delete-comment/{id}', [CommentController::class, 'delete'])->name('comment.delete');
    Route::post('/update-comment/{id}', [CommentController::class, 'update'])->name('comment.update');

});


//Admin Protected Routes
Route::middleware(['auth', 'admin'])->group(function () {
    //User Functionalities
    Route::get('/admin/list-users', [AdminController::class, 'index'])->name('all-users');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::put('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle.status');

    //Project Functionalities
    Route::get('/admin/list-projects', [ProjectController::class, 'index'])->name('all-projects');
    Route::post('projects/{project}/update', [ProjectController::class, 'update'])->name('project.update');
    Route::post('projects/{project}/delete', [ProjectController::class, 'destroy'])->name('project.delete');
    Route::post('projects/create', [ProjectController::class, 'store'])->name('project.create');
});

