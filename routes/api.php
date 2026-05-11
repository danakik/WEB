<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\CommentController;

use App\Http\Controllers\Api\UserController;


Route::apiResource('projects', ProjectController::class);

Route::apiResource('tasks', TaskController::class);

Route::apiResource('comments', CommentController::class);


Route::apiResource('users', UserController::class);
Route::apiResource('projects', ProjectController::class);
Route::apiResource('tasks', TaskController::class);
Route::apiResource('comments', CommentController::class);