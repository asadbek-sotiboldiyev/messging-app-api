<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('/auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
});

Route::prefix('/user')->group(function () {
    Route::get('/getMe', [UserController::class, 'index'])->middleware('auth:sanctum');
    Route::get('/chats', [UserController::class, 'chats']);
    Route::get('/{id}', [UserController::class, 'get_user']);
    Route::get('/{id}/messages', [UserController::class, 'messages']);
    Route::get('/{id}/chats', [UserController::class, 'user_chats']);
});

Route::resource('/messages', MessageController::class)->middleware('auth:sanctum');

Route::resource('/chats', ChatController::class)->middleware('auth:sanctum');
Route::post('/chats/{chat_id}/sendMessage', [MessageController::class, 'store'])->middleware('auth:sanctum');
