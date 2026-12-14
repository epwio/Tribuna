<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','Трибуна') · Дневник болельщика</title><link rel="stylesheet" href="/style.css"><link rel="stylesheet" href="/analytics.css"><script src="/diary.js"></script></head>
<body><header><nav><a class="brand" href="/"><i></i>ТРИБУНА</a>
<a class="optional" href="/about">О проекте</a>
@auth
<a href="/dashboard">Матчи</a><a href="/profile">{{ Str::limit(auth()->user()->name,15) }}</a>
@if(auth()->user()->is_admin)<a href="/admin">Админка</a>@endif
<form action="/logout" method="post">@csrf<button class="link">Выйти</button></form>
@else<a href="/login">Войти</a><a class="btn" href="/register">Регистрация</a>@endauth
<button type="button" aria-label="Переключить тему" id="theme">☾</button></nav></header>
<main>
@if(session('ok'))<p class="notice">{{session('ok')}}</p>@endif
@if($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
@yield('content')
</main>
<footer><span>Трибуна · 2026</span><a href="/about">О проекте</a><a href="/api/documentation">Swagger API ↗</a></footer></body></html>
