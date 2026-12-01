<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\AuthController;

// مسارات تسجيل الحساب وتسجيل الدخول
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// المسارات المحمية بتسجيل الدخول
Route::middleware('auth:sanctum')->group(function () {

    // بيانات المستخدم
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // تسجيل الخروج
    Route::post('/logout', [AuthController::class, 'logout']);

    // الأقسام
    Route::apiResource('categories', CategoryController::class);

    // الكتب
    Route::apiResource('books', BookController::class);
});