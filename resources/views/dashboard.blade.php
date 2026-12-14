@extends('layout')
@section('content')
<section class="hero"><small>ЛИЧНЫЙ ДНЕВНИК　 /　 {{ now()->format('Y') }}</small>
<h1>{{ $intro?->title ?? 'Мои матчи' }}<span>.</span></h1>
<a class="btn lime" href="/games/create">＋　Добавить матч</a></section>
@if(request()->filled('q') || request()->filled('league') || request()->filled('stars'))
<p>Статистика по фильтру · <a href="/dashboard">Показать все матчи ↗</a></p>
@endif
<div class="stats">@foreach(['Матчей'=>$stats->total,'Голов'=>$stats->goals??0,'Средняя оценка'=>$stats->total?number_format($stats->average,1,',','').' / 5':'—'] as $label=>$value)
<article><small>{{ $label }}</small><b>{{ $value }}</b></article>@endforeach</div>
@include('analytics')
<h2>История игр · {{ $games->total() }}</h2>
<form class="filters"><input aria-label="Команда" placeholder="Поиск по команде" name="q" value="{{request('q')}}" maxlength="80">
<select aria-label="Турнир" name="league"><option value="">Все турниры</option>@foreach($leagues as $league)<option @selected(request('league')===$league)>{{ $league }}</option>@endforeach</select>
<label><input type="checkbox" name="stars" value="5" @checked(request('stars'))> Только 5 ★</label>
<button>Найти</button><a href="/dashboard">Сбросить</a></form>
<div class="list">
@forelse($games as $g)
<a class="row" href="/games/{{$g->id}}">
<div>{{ date('d.m.Y',strtotime($g->played_on)) }}<em>{{ $g->league }}</em></div>
<strong>{{ $g->home }}</strong><b>{{ $g->home_score }} : {{ $g->away_score }}</b><strong>{{ $g->away }}</strong>
<div class="score">★ {{ $g->rating }}　↗</div>
</a>
@empty<article>{{ request()->hasAny(['q','league','stars'])?'Матчей с такими параметрами нет. Попробуйте другой фильтр.':'Дневник пока пуст. Добавьте первый матч.' }}</article>@endforelse
</div>
<div class="pages">@if($games->previousPageUrl())<a href="{{$games->previousPageUrl()}}">← Назад</a>@endif {{ $games->currentPage() }} / {{ $games->lastPage() }} @if($games->nextPageUrl())<a href="{{$games->nextPageUrl()}}">Далее →</a>@endif</div>
@endsection
