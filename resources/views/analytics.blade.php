@if($recent->isNotEmpty())
<section class="charts" aria-label="Статистика выбранных матчей">
 <div class="trend">
  <div class="chartHead"><h3>Последние игры</h3>
   <div class="switch" role="group" aria-label="Показатель">
    <button type="button" data-mode="goals" aria-pressed="true">Голы</button>
    <button type="button" data-mode="rating" aria-pressed="false">Оценка</button>
   </div>
  </div>
  <div id="bars" aria-label="Матчи от ранних к поздним">
   @foreach($recent as $match)
   <button type="button" class="bar" data-id="{{$match->id}}" data-goals="{{$match->home_score+$match->away_score}}" data-rating="{{$match->rating}}"
     data-label="{{date('d.m.Y',strtotime($match->played_on))}} · {{$match->home}} {{$match->home_score}} : {{$match->away_score}} {{$match->away}}"
     aria-pressed="{{ $loop->last?'true':'false' }}">
     <span>{{$match->home_score+$match->away_score}}</span><i></i>
   </button>
   @endforeach
  </div>
  <a id="selection" aria-live="polite" href="/games/{{$recent->last()->id}}">Открыть последнюю игру ↗</a>
 </div>
 <div class="outcomes">
  <h3>Исходы матчей</h3>
  <div class="breakdown">
   <div class="ring" aria-hidden="true" style="--home:{{100*$stats->wins/$stats->total}}%;--draw:{{100*($stats->wins+$stats->draws)/$stats->total}}%"><b>{{$stats->total}}</b></div>
   <div class="legend">
    @foreach(['Хозяева'=>$stats->wins,'Ничья'=>$stats->draws,'Гости'=>$stats->total-$stats->wins-$stats->draws] as $kind=>$count)
     <div><i></i>{{$kind}}<b>{{$count}}</b></div>
    @endforeach
   </div>
  </div>
 </div>
</section>
@endif
