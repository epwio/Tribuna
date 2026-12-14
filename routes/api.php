<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{DiaryController,TokenController};
use App\Models\Maintext;
Route::get('/maintext',fn()=>response()->json(Maintext::first()));
Route::middleware('throttle:10,1')->group(function(){
 Route::post('/login',[TokenController::class,'login']);
 Route::post('/register',[TokenController::class,'register']);
});
Route::middleware('auth:sanctum')->group(function(){
 Route::get('/profile',[TokenController::class,'profile']);
 Route::post('/logout',[TokenController::class,'logout']);
 Route::apiResource('games',DiaryController::class)->names('api.games');
});
