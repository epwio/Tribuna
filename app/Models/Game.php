<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Game extends Model {
 protected $fillable=['played_on','league','home','away','home_score','away_score','rating','note'];
 public function user(){return $this->belongsTo(User::class);}
}
