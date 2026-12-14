<?php
use App\Http\Controllers\Auth\{RegisteredUserController,AuthenticatedSessionController,PasswordController};
use Illuminate\Support\Facades\Route;
Route::middleware('guest')->group(function(){
 foreach(['login'=>AuthenticatedSessionController::class,'register'=>RegisteredUserController::class] as $path=>$controller){
  Route::get($path,[$controller,'create'])->name($path);
  Route::post($path,[$controller,'store']);
 }
});
Route::post('logout',[AuthenticatedSessionController::class,'destroy'])->middleware('auth')->name('logout');
Route::put('password',[PasswordController::class,'update'])->middleware('auth')->name('password.update');
