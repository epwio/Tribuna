<?php
namespace App;
use OpenApi\Attributes as OA;
#[OA\Info(version:'1.0', title:'Трибуна', description:'Выполните login и вставьте токен в Authorize. Доступны только свои матчи.')]
#[OA\SecurityScheme(securityScheme:'bearerAuth',type:'http',scheme:'bearer')]
class ApiSpec {
 #[OA\Get(path:'/api/maintext',
  summary:'Текст главной страницы',
  responses:[new OA\Response(response:200,description:'Текст главной страницы')])]
 public function request0():void {}
 #[OA\Post(path:'/api/register',
  summary:'Регистрация',
  requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',required:['name','email','password','password_confirmation'],properties:[new OA\Property(property:'name',type:'string',example:"Тест"),new OA\Property(property:'email',type:'string',example:"test@example.com"),new OA\Property(property:'password',type:'string',example:"Tribuna27!"),new OA\Property(property:'password_confirmation',type:'string',example:"Tribuna27!")])),
  responses:[new OA\Response(response:201,description:'Регистрация'),new OA\Response(response:422,description:'Ошибка полей')])]
 public function request1():void {}
 #[OA\Post(path:'/api/login',
  summary:'Вход',
  requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',required:['email','password'],properties:[new OA\Property(property:'email',type:'string',example:"fan@tribuna.test"),new OA\Property(property:'password',type:'string',example:"Tribuna27!")])),
  responses:[new OA\Response(response:200,description:'Вход'),new OA\Response(response:401,description:'Требуется вход'),new OA\Response(response:422,description:'Ошибка полей')])]
 public function request2():void {}
 #[OA\Get(path:'/api/profile',
  summary:'Профиль',
  security:[['bearerAuth'=>[]]],
  responses:[new OA\Response(response:200,description:'Профиль'),new OA\Response(response:401,description:'Требуется вход')])]
 public function request3():void {}
 #[OA\Get(path:'/api/games',
  summary:'Список матчей',
  security:[['bearerAuth'=>[]]],
  parameters:[new OA\Parameter(name:'q',in:'query',schema:new OA\Schema(type:'string')),new OA\Parameter(name:'league',in:'query',schema:new OA\Schema(type:'string')),new OA\Parameter(name:'stars',in:'query',schema:new OA\Schema(type:'string')),new OA\Parameter(name:'page',in:'query',schema:new OA\Schema(type:'string'))],
  responses:[new OA\Response(response:200,description:'Список матчей'),new OA\Response(response:401,description:'Требуется вход')])]
 public function request4():void {}
 #[OA\Post(path:'/api/games',
  summary:'Добавить матч',
  security:[['bearerAuth'=>[]]],
  requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',required:['played_on','league','home','away','home_score','away_score','rating'],properties:[new OA\Property(property:'played_on',type:'string',example:"2025-05-25"),new OA\Property(property:'league',type:'string',example:"Премьер-лига"),new OA\Property(property:'home',type:'string',example:"Liverpool"),new OA\Property(property:'away',type:'string',example:"Crystal Palace"),new OA\Property(property:'home_score',type:'integer',example:1),new OA\Property(property:'away_score',type:'integer',example:1),new OA\Property(property:'rating',type:'integer',example:4),new OA\Property(property:'note',type:'string',example:"Финальный тур")])),
  responses:[new OA\Response(response:201,description:'Добавить матч'),new OA\Response(response:401,description:'Требуется вход'),new OA\Response(response:422,description:'Ошибка полей')])]
 public function request5():void {}
 #[OA\Get(path:'/api/games/{game}',
  summary:'Открыть карточку',
  security:[['bearerAuth'=>[]]],
  parameters:[new OA\Parameter(name:'game',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
  responses:[new OA\Response(response:200,description:'Открыть карточку'),new OA\Response(response:401,description:'Требуется вход'),new OA\Response(response:404,description:'Запись недоступна')])]
 public function request6():void {}
 #[OA\Put(path:'/api/games/{game}',
  summary:'Обновить матч',
  security:[['bearerAuth'=>[]]],
  parameters:[new OA\Parameter(name:'game',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
  requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',required:['played_on','league','home','away','home_score','away_score','rating'],properties:[new OA\Property(property:'played_on',type:'string',example:"2025-05-25"),new OA\Property(property:'league',type:'string',example:"Премьер-лига"),new OA\Property(property:'home',type:'string',example:"Liverpool"),new OA\Property(property:'away',type:'string',example:"Crystal Palace"),new OA\Property(property:'home_score',type:'integer',example:1),new OA\Property(property:'away_score',type:'integer',example:1),new OA\Property(property:'rating',type:'integer',example:5),new OA\Property(property:'note',type:'string',example:"Финальный тур")])),
  responses:[new OA\Response(response:200,description:'Обновить матч'),new OA\Response(response:401,description:'Требуется вход'),new OA\Response(response:422,description:'Ошибка полей'),new OA\Response(response:404,description:'Запись недоступна')])]
 public function request7():void {}
 #[OA\Delete(path:'/api/games/{game}',
  summary:'Удалить матч',
  security:[['bearerAuth'=>[]]],
  parameters:[new OA\Parameter(name:'game',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
  responses:[new OA\Response(response:204,description:'Удалить матч'),new OA\Response(response:401,description:'Требуется вход'),new OA\Response(response:404,description:'Запись недоступна')])]
 public function request8():void {}
 #[OA\Post(path:'/api/logout',
  summary:'Отозвать токен',
  security:[['bearerAuth'=>[]]],
  responses:[new OA\Response(response:204,description:'Отозвать токен'),new OA\Response(response:401,description:'Требуется вход')])]
 public function request9():void {}
}
