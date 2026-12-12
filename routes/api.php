<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\NotificationController;
use App\Http\Resources\UserResource;


Route::get('/user', function (Request $request) {
    return UserResource::make($request->user())->resolve($request);
})->middleware('auth:sanctum');

Route::get('/products', [ProductApiController::class, 'index']);

Route::get('/products/{product}', [ProductApiController::class, 'show']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/products', [ProductApiController::class, 'store']);

    Route::put('/products/{product}', [ProductApiController::class, 'update']);

    Route::delete('/products/{product}', [ProductApiController::class, 'destroy']);
});

Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:api-login');

Route::post('/register', [AuthApiController::class, 'register'])
    ->middleware('throttle:api-register');

Route::post('/logout', [AuthApiController::class, 'logout'])->middleware('auth:sanctum');

Route::post('/orders/{order}/resend-conf-mail', [OrderController::class, 'resendConfirmationMail'])->middleware(['auth:sanctum','throttle:resend-confirmation-email']);

Route::get('/notifications',[NotificationController::class, 'index'])->middleware('auth:sanctum');

Route::patch('/notifications/{id}/read',[NotificationController::class, 'read'])->middleware('auth:sanctum');

Route::patch('/notifications/read-all',[NotificationController::class, 'readAll'])->middleware('auth:sanctum');