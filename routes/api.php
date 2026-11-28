<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\StudentController;
use App\Http\Controllers\API\CourseController;

Route::apiResource('students', StudentController::class);
Route::apiResource('courses', CourseController::class);