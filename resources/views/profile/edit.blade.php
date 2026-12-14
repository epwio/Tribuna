@extends('layout')
@section('content')
<section class="panel narrow"><a href="/dashboard">← Мой дневник</a><h2>Профиль</h2>
@if(session('status'))<p class="notice">Изменения сохранены</p>@endif
<form method="post" action="/profile" class="stack">@csrf @method('PATCH')
<label>Имя<input name="name" value="{{old('name',$user->name)}}" required></label>
<label>Электронная почта<input type="email" name="email" required value="{{old('email',$user->email)}}"></label><button>Сохранить</button></form>
<details @if($errors->updatePassword->any()) open @endif><summary>Изменить пароль</summary>
<p class="error">{{$errors->updatePassword->first()}}</p>
<form class="stack" method="post" action="/password">@csrf @method('PUT')
<label>Текущий пароль<input type="password" name="current_password" required></label>
<label>Новый пароль<input type="password" name="password" minlength="8" required></label>
<label>Повторите пароль<input type="password" name="password_confirmation" required></label><button>Изменить пароль</button></form></details>
<details @if($errors->userDeletion->any()) open @endif><summary>Удалить профиль</summary><p class="error">{{$errors->userDeletion->first()}}</p>
<form class="stack" method="post" action="/profile" onsubmit="return confirm('Удалить аккаунт со всеми матчами?')">@csrf @method('DELETE')
<label>Введите пароль<input type="password" name="password" required></label><button class="danger">Удалить профиль и матчи</button></form></details>
</section>
@endsection
