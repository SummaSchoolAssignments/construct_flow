<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\projectController;
use App\Http\Controllers\sitesController;

Route::get('/', function () {
    return view('home');
});

// Projects - Full CRUD
Route::get('/projects', [projectController::class, 'index'])->name('projects.index');
Route::get('/projects/create', [projectController::class, 'create'])->name('projects.create');
Route::post('/projects', [projectController::class, 'store'])->name('projects.store');
Route::get('/projects/{project}', [projectController::class, 'show'])->name('projects.show');
Route::get('/projects/{project}/edit', [projectController::class, 'edit'])->name('projects.edit');
Route::put('/projects/{project}', [projectController::class, 'update'])->name('projects.update');
Route::delete('/projects/{project}', [projectController::class, 'destroy'])->name('projects.destroy');

// Sites - Full CRUD
Route::get('/sites', [sitesController::class, 'index'])->name('sites.index');
Route::get('/sites/create', [sitesController::class, 'create'])->name('sites.create');
Route::post('/sites', [sitesController::class, 'store'])->name('sites.store');
Route::get('/sites/{site}', [sitesController::class, 'show'])->name('sites.show');
Route::get('/sites/{site}/edit', [sitesController::class, 'edit'])->name('sites.edit');
Route::put('/sites/{site}', [sitesController::class, 'update'])->name('sites.update');
Route::delete('/sites/{site}', [sitesController::class, 'destroy'])->name('sites.destroy');