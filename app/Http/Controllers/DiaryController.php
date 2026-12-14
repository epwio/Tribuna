<?php
namespace App\Http\Controllers;
use App\Http\Requests\GameRequest;
use App\Models\{Game,Maintext};
use Illuminate\Http\Request;
class DiaryController extends Controller {
 public function index(Request $r){
  $r->validate(['q'=>'nullable|string|max:80','league'=>'nullable|string|max:60','stars'=>'nullable|in:5']);
  $all=$r->user()->games();
  $query=(clone $all)->when($r->filled('q'),fn($q)=>$q->where(fn($w)=>$w->where('home','like','%'.$r->q.'%')->orWhere('away','like','%'.$r->q.'%')))
    ->when($r->filled('league'),fn($q)=>$q->where('league',$r->league))
    ->when($r->stars,fn($q)=>$q->where('rating',5));
  $games=(clone $query)->orderByDesc('played_on')->orderByDesc('id')->paginate(8)->withQueryString();
  if($r->is('api/*')) return response()->json($games);
  $stats=(clone $query)->selectRaw('count(*) as total, sum(home_score+away_score) as goals,
      avg(rating) as average, sum(case when home_score > away_score then 1 else 0 end) as wins,
      sum(case when home_score = away_score then 1 else 0 end) as draws')->first();
  $recent=(clone $query)->orderByDesc('played_on')->orderByDesc('id')->limit(12)->get()->reverse()->values();
  return view('dashboard',compact('games','stats','recent')+['leagues'=>$all->distinct()->orderBy('league')->pluck('league'),'intro'=>Maintext::first()]);
 }
 public function create(){return view('game',['game'=>new Game]);}
 public function store(GameRequest $r){
  $game=$r->user()->games()->create($r->validated());
  return $r->is('api/*')?response()->json($game,201):to_route('dashboard')->with('ok','Матч добавлен');
 }
 public function show(Request $r,Game $game){
  abort_unless($r->user()->is($game->user),404);
  return $r->is('api/*')?response()->json($game):view('game',compact('game'));
 }
 public function update(GameRequest $r,Game $game){
  abort_unless($r->user()->is($game->user),404);
  $game->update($r->validated());
  return $r->is('api/*')?response()->json($game->refresh()):to_route('dashboard')->with('ok','Изменения сохранены');
 }
 public function destroy(Request $r,Game $game){
  abort_unless($r->user()->is($game->user),404);
  $game->delete();
  return $r->is('api/*')?response()->noContent():to_route('dashboard')->with('ok','Матч удалён');
 }
}
