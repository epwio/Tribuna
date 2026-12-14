@extends('layout')
@section('content')
<section class="panel"><a href="/dashboard">← Все матчи</a>
<h2>{{ $game->exists?'Карточка матча':'Новый матч' }}</h2>
<form class="stack" action="/games{{ $game->exists?'/'.$game->id:'' }}" method="post">@csrf
@if($game->exists) @method('PUT') @endif
<div class="pair"><label>Дата<input type="date" name="played_on" max="{{today()->toDateString()}}" required value="{{old('played_on',$game->played_on??today()->toDateString())}}"></label>
<label>Турнир<input name="league" required maxlength="60" placeholder="Премьер-лига" value="{{old('league',$game->league)}}"></label></div>
<div class="pair">@foreach(['home'=>'Хозяева','away'=>'Гости'] as $team=>$label)
<div class="stack"><label>{{$label}}<input name="{{$team}}" required maxlength="40" value="{{old($team,$game->$team)}}"></label>
<label>Голы<input type="number" min="0" max="99" name="{{$team}}_score" required value="{{old($team.'_score',$game->{$team.'_score'}??0)}}"></label></div>
@endforeach</div>
<label>Оценка<select name="rating">@foreach(range(5,1) as $i)<option value="{{$i}}" @selected(old('rating',$game->rating??5)==$i)>{{str_repeat('★',$i)}}</option>@endforeach</select></label>
<label>Заметка<textarea name="note" rows="4" maxlength="1500" placeholder="Чем запомнилась игра?">{{old('note',$game->note)}}</textarea></label>
<button>Сохранить матч</button></form>
@if($game->exists)<form method="post" action="/games/{{$game->id}}" onsubmit="return confirm('Удалить запись?')">@csrf @method('DELETE')<button class="danger">Удалить матч</button></form>@endif</section>
@endsection
