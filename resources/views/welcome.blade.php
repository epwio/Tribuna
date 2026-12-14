@extends('layout')
@section('content')
<section class="hero landing">
<small>01 / ДНЕВНИК БОЛЕЛЬЩИКА</small>
<h1>Игра остаётся<br>с тобой<span>.</span></h1>
<p>{{ $intro?->body ?? 'Ваш дневник футбольных матчей.' }}</p>
<a class="btn lime" href="/register">Создать дневник　↗</a> <a class="plain" href="/login">Войти</a>
</section>
<section class="features">
<article><small>01　/　АРХИВ</small><h2>Каждый матч</h2>Запишите команды, турнир и счёт. Дневник сам расставит игры по датам.</article>
<article><small>02　/　ВПЕЧАТЛЕНИЯ</small><h2>Ваша оценка</h2>Поставьте от одной до пяти звёзд и оставьте пару слов о главном моменте.</article>
<article><small>03　/　СТАТИСТИКА</small><h2>Сезон в цифрах</h2>Следите за количеством голов, средней оценкой и находите лучшие игры.</article>
</section>
@endsection
