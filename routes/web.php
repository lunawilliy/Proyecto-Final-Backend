<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\MemberController;

Route::get('/', function () {
    return redirect()->route('projects.index');
});

Route::middleware('auth')->group(function () {

    Route::resource('projects', ProjectController::class);
    Route::resource('projects.tasks', TaskController::class);

    Route::post('projects/{project}/members', [MemberController::class, 'store']);
    Route::delete('projects/{project}/members/{user}', [MemberController::class, 'destroy']);

    Route::patch('tasks/{task}/status', [TaskController::class, 'status']);
    Route::patch('tasks/{task}/assign', [TaskController::class, 'assign']);

});

require __DIR__.'/auth.php';