<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{DiaryController,ProfileController};
use App\Models\Maintext;

Route::get('/',fn()=>auth()->check()?to_route('dashboard'):view('welcome',['intro'=>Maintext::first()]))->name('home');
Route::view('/about','about')->name('about');
Route::middleware('auth')->group(function(){
 Route::get('/dashboard',[DiaryController::class,'index'])->name('dashboard');
 Route::resource('games',DiaryController::class)->except(['index','edit']);
 Route::get('/profile',[ProfileController::class,'edit'])->name('profile.edit');
 Route::patch('/profile',[ProfileController::class,'update'])->name('profile.update');
 Route::delete('/profile',[ProfileController::class,'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';
