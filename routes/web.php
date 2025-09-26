<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;

Route::get('/', function () { return redirect()->route('tasks.index'); });

Route::resource('tasks', TaskController::class)->except(['show']);
Route::post('tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');

    Route::resource('projects', ProjectController::class)->only(['index','store']);
