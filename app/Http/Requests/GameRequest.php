<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class GameRequest extends FormRequest {
 public function rules():array {
  return ['played_on'=>'required|date_format:Y-m-d|before_or_equal:today',
    'league'=>'required|string|max:60','home'=>'required|string|max:40',
    'away'=>'required|string|max:40|different:home',
    'home_score'=>'required|integer|between:0,99','away_score'=>'required|integer|between:0,99',
    'rating'=>'required|integer|between:1,5','note'=>'nullable|string|max:1500'];
 }
 public function messages():array {
  return ['required'=>'Заполните все обязательные поля.','different'=>'Выберите разные команды.',
   'before_or_equal'=>'Матч ещё не сыгран.','between'=>'Значение вне допустимого диапазона.',
   'max'=>'Проверьте длину текста.'];
 }
}
