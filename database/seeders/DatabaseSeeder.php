<?php
namespace Database\Seeders;
use App\Models\{User,Maintext};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
 public function run():void {
  Maintext::firstOrCreate([],['title'=>'Мои матчи','body'=>'Сохраняйте счёт, ставьте оценки и записывайте моменты, которые хочется пересмотреть.']);
  if(!app()->environment('local','testing')) return;
  foreach(['fan','admin'] as $name){
   $u=User::firstOrCreate(['email'=>$name.'@tribuna.test'],['name'=>$name==='fan'?'Максим':'Администратор','password'=>'Tribuna27!','is_admin'=>$name==='admin']);
   if($u->wasRecentlyCreated && $name==='fan') $u->games()->createMany(json_decode(file_get_contents(__DIR__.'/games.json'),true));
  }
 }
}
