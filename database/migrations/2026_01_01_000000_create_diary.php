<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
 public function up(): void {
  Schema::table('users',fn(Blueprint $t)=>$t->boolean('is_admin')->default(false));
  Schema::create('maintexts',function(Blueprint $t){
   $t->id(); $t->string('title'); $t->text('body'); $t->timestamps();
  });
  Schema::create('games',function(Blueprint $t){
   $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
   $t->date('played_on'); $t->string('league'); $t->string('home'); $t->string('away');
   $t->unsignedTinyInteger('home_score'); $t->unsignedTinyInteger('away_score');
   $t->unsignedTinyInteger('rating'); $t->text('note')->nullable();
   $t->timestamps(); $t->index(['user_id','played_on']);
  });
 }
 public function down():void {
  Schema::dropIfExists('games'); Schema::dropIfExists('maintexts');
  Schema::table('users',fn(Blueprint $t)=>$t->dropColumn('is_admin'));
 }
};
