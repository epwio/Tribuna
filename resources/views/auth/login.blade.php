@extends('layout')
@section('content')
<section class="panel narrow"><small>ЛИЧНЫЙ КАБИНЕТ</small><h2>Вход в дневник</h2>
<form class="stack" method="post" action="/login">@csrf
<label>Электронная почта<input type="email" name="email" required autocomplete="email" value="{{old('email')}}"></label>
<label>Пароль<input type="password" name="password" required autocomplete="current-password"></label>
<label><input name="remember" type="checkbox"> Запомнить меня</label>
<button>Войти</button><a href="/register">Создать аккаунт →</a></form></section>
@endsection
