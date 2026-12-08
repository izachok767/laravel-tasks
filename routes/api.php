<?php

use App\Http\Controllers\Api\TaskApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tasks', ApiTaskController::class)->names('api.tasks');

