<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('auth')->group(function(){
    Route::post('/register',[App\Http\Controllers\UserAuthController::class,'register']);
    Route::post('/login',[App\Http\Controllers\UserAuthController::class,'login']);
    Route::post('/logout',[App\Http\Controllers\UserAuthController::class,'logout'])->middleware('auth:api');
});
Route::prefix('categories')->middleware('auth:api')->group(function(){
    Route::get('/',[App\Http\Controllers\CategoryController::class,'index']);
    Route::post('/',[App\Http\Controllers\CategoryController::class,'store']);
    Route::get('/{id}',[App\Http\Controllers\CategoryController::class,'show']);
    Route::put('/{id}',[App\Http\Controllers\CategoryController::class,'update']);
    Route::delete('/{id}',[App\Http\Controllers\CategoryController::class,'destroy']);
});
Route::prefix('tools')->middleware(['auth:api', 'local'])->group(function(){
    Route::get('/{lang}',[App\Http\Controllers\ToolController::class,'index']);
    Route::post('/',[App\Http\Controllers\ToolController::class,'store']);
    Route::post('/{id}/images',[App\Http\Controllers\ToolImagesController::class,'store']);
    Route::get('/{id}',[App\Http\Controllers\ToolController::class,'show']);
    Route::delete('/{id}',[App\Http\Controllers\ToolController::class,'destroy']);
});
Route::prefix('bookings')->middleware(['auth:api', 'local'])->group(function(){
    Route::get('/{lang}',[App\Http\Controllers\BookingController::class,'index']);
    Route::get('/user',[App\Http\Controllers\BookingController::class,'userBookings']);
    Route::put('/{id}/status',[App\Http\Controllers\BookingController::class,'updateStatus']);
    Route::get('/search',[App\Http\Controllers\BookingController::class,'searchByLocation']);
    Route::post('/',[App\Http\Controllers\BookingController::class,'store']);
    Route::get('/{id}',[App\Http\Controllers\BookingController::class,'show']);
    Route::put('/{id}',[App\Http\Controllers\BookingController::class,'update']);
    Route::delete('/{id}',[App\Http\Controllers\BookingController::class,'destroy']);
});
Route::prefix('reviews')->middleware('auth:api')->group(function(){
    Route::get('/',[App\Http\Controllers\ReviewController::class,'index']);
    Route::post('/',[App\Http\Controllers\ReviewController::class,'store']);
});
