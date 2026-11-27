<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TasksController;

Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/dashboard', function () {
  return view('dashboard.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
  // dashboard index
  Route::get('/dashboard',  function () {
    return view('dashboard.index');
  })->name('dashboard');

  // my projects 
  Route::resource('/dashboard/my-projects', ProjectController::class)
    ->names('dashboard.my-projects')
    ->except(['destroy']);
});

Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::get('/tasks/preview', function () {
  return view('tasks.show');
})->name('tasks.preview');
Route::resource("/tasks", TasksController::class);