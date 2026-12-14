<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TokenController extends Controller{
 public function register(Request $r){
  $user=User::create($r->validate(['name'=>'required|string|max:80','email'=>'required|email|max:255|unique:users','password'=>'required|string|min:8|max:72|confirmed']));
  return response()->json(['token'=>$user->createToken('client')->plainTextToken],201);
 }
 public function login(Request $r){
  $r->validate(['email'=>'required|email','password'=>'required|string']);
  $user=User::whereEmail($r->email)->first();
  abort_unless($user && Hash::check($r->password,$user->password),401,'Неверный email или пароль');
  return ['token'=>$user->createToken('client')->plainTextToken];
 }
 public function profile(Request $r){return $r->user()->only(['id','name','email']);}
 public function logout(Request $r){
  $r->user()->currentAccessToken()->delete();
  return response()->noContent();
 }
}
