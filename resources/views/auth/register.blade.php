@extends('layout')
@section('content')
<section class="panel narrow"><small>НОВЫЙ ПРОФИЛЬ</small><h2>Регистрация</h2>
<form method="post" action="/register" class="stack">@csrf
<label>Имя<input name="name" required maxlength="80" value="{{old('name')}}"></label>
<label>Электронная почта<input name="email" type="email" required value="{{old('email')}}"></label>
<label>Пароль<input name="password" type="password" required minlength="8" placeholder="Не менее 8 символов"></label>
<label>Повторите пароль<input name="password_confirmation" type="password" required minlength="8"></label>
<button>Создать дневник</button><a href="/login">Уже есть аккаунт? Войти →</a></form></section>
@endsection
