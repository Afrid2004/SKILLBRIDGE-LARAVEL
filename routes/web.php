<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\FreelancerProfileController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\TasksController;

Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/dashboard', function () {
  return view('dashboard.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {

  // Dashboard
  Route::get('/dashboard', function () {
    return view('dashboard.index');
  })->name('dashboard');

  // profile
  Route::get('/dashboard/my-profile', [FreelancerProfileController::class, 'index'])->name('dashboard.my-profile');
  Route::get('/dashboard/my-profile/{id}/edit', [FreelancerProfileController::class, 'edit'])->name('dashboard.my-profile.edit');
  Route::put('/dashboard/my-profile/{id}', [FreelancerProfileController::class, 'update'])->name('dashboard.my-profile.update');

  // Client Projects
  Route::middleware('role:client')->group(function () {
    Route::resource('/dashboard/my-projects', ProjectController::class)
      ->names('dashboard.my-projects')
      ->except(['destroy']);
  });

  // Admin Projects
  Route::middleware('role:admin|super admin')->group(function () {
    // projects
    Route::get('/dashboard/projects', [AdminProjectController::class, 'index'])->name('admin.projects.index');
    Route::get('/dashboard/projects/{id}', [AdminProjectController::class, 'show'])->name('admin.projects.show');

    // pending projects
    Route::get('/dashboard/pending-projects', [AdminProjectController::class, 'pendingProjects'])->name('admin.pending-projects.index');
    Route::patch('/dashboard/pending-projects/{id}/status', [AdminProjectController::class, 'updateStatus'])->name('admin.pending-projects.updateStatus');
  });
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
Route::get('/tasks', [TasksController::class, 'index'])
  ->name('tasks.index');

Route::get('/tasks/{id}', [TasksController::class, 'show'])
  ->name('tasks.show');

Route::get('/tasks/{id}/submit-proposal', [TasksController::class, 'submitProposal'])
  ->middleware('auth')
  ->name('tasks.submit-proposal');


// Proposal Routes
Route::middleware('auth')->group(function () {
  Route::post('/proposals', [ProposalController::class, 'store'])
    ->name('proposals.store');

  Route::get('/proposals/{proposal}/edit', [ProposalController::class, 'edit'])
    ->name('proposals.edit');

  Route::put('/proposals/{proposal}', [ProposalController::class, 'update'])
    ->name('proposals.update');
});
