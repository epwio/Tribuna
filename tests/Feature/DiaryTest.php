<?php
namespace Tests\Feature;
use App\Models\{User,Game};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiaryTest extends TestCase {
 use RefreshDatabase;
 private array $game=['played_on'=>'2025-01-15','league'=>'Cup','home'=>'Arsenal','away'=>'Everton','home_score'=>1,'away_score'=>0,'rating'=>5];
 public function test_private_pages(){
  $this->get('/dashboard')->assertRedirect('/login');
  $this->getJson('/api/games')->assertUnauthorized();
  $this->get('/about')->assertOk();
  $this->get('/api/documentation')->assertOk();
 }
 public function test_signup_profile_and_logout(){
  $this->post('/register',['name'=>'Fan','email'=>'fan@example.com','password'=>'Password123','password_confirmation'=>'Password123','is_admin'=>true])->assertRedirect('/dashboard');
  $this->assertAuthenticated();
  $this->get('/dashboard')->assertOk();
  $this->patch('/profile',['name'=>'New','email'=>'fan@example.com'])->assertRedirect('/profile');
  $this->assertDatabaseHas('users',['name'=>'New','is_admin'=>false]);
  $this->get('/admin')->assertForbidden();
  $this->post('/logout')->assertRedirect('/');
  $this->assertGuest();
 }
 public function test_web_diary(){
  $user=User::factory()->create();
  $this->actingAs($user)->post('/games',$this->game)->assertRedirect('/dashboard');
  $id=Game::firstOrFail()->id;
  $this->get('/dashboard?q=Arsenal')->assertSee('Everton');
  $this->get('/dashboard?q=Roma')->assertDontSee('Everton');
  $this->put("/games/$id",array_replace($this->game,['rating'=>2]))->assertRedirect('/dashboard');
  $this->assertDatabaseHas('games',['rating'=>2]);
  $this->delete("/games/$id")->assertRedirect('/dashboard');
  $this->assertDatabaseCount('games',0);
 }
 public function test_other_diaries_are_private(){
  $a=User::factory()->create(); $b=User::factory()->create();
  $id=$a->games()->create($this->game)->id;
  $this->actingAs($b)->get("/games/$id")->assertNotFound();
  $this->get('/dashboard?q=Everton')->assertDontSee('Arsenal');
  $this->getJson("/api/games/$id")->assertNotFound();
  $this->putJson("/api/games/$id",$this->game)->assertNotFound();
  $this->deleteJson("/api/games/$id")->assertNotFound();
  $this->assertDatabaseCount('games',1);
 }
 public function test_invalid_inputs(){
  $this->actingAs(User::factory()->create())->postJson('/api/games',array_replace($this->game,['rating'=>8,'home_score'=>-2,'away'=>'Arsenal','played_on'=>'2099-01-01']))->assertUnprocessable()->assertJsonValidationErrors(['rating','home_score','away','played_on']);
 }
 public function test_rest_crud(){
  $this->actingAs(User::factory()->create());
  $id=$this->postJson('/api/games',$this->game)->assertCreated()->json('id');
  $this->getJson('/api/games')->assertJsonPath('total',1);
  $this->getJson("/api/games/$id")->assertJsonPath('home','Arsenal');
  $this->putJson("/api/games/$id",array_replace($this->game,['home'=>'Roma']))->assertJsonPath('home','Roma');
  $this->deleteJson("/api/games/$id")->assertNoContent();
 }
 public function test_token(){
  $data=['name'=>'Fan','email'=>'api@example.com','password'=>'Password123','password_confirmation'=>'Password123'];
  $this->postJson('/api/register',$data)->assertCreated()->assertJsonStructure(['token']);
  $token=$this->postJson('/api/login',$data)->assertOk()->json('token');
  $this->withToken($token)->getJson('/api/profile')->assertJsonPath('email',$data['email']);
  $this->withToken($token)->postJson('/api/logout')->assertNoContent();
  $this->assertDatabaseCount('personal_access_tokens',1);
 }
 public function test_charts_use_the_entire_filtered_diary(){
  $fan=User::factory()->create();
  foreach(range(1,13) as $i) $fan->games()->create($this->game);
  $fan->games()->create(array_replace($this->game,['home'=>'Roma','away_score'=>1,'rating'=>3]));
  $this->actingAs($fan)->get('/dashboard?page=2')->assertOk()
    ->assertViewHas('recent',fn($items)=>$items->count()===12 && $items->last()->home==='Roma')
    ->assertViewHas('stats',fn($s)=>$s->total==14 && $s->wins==13 && $s->draws==1);
  $this->get('/dashboard?stars=5')->assertDontSee('Roma')
    ->assertViewHas('stats',fn($s)=>$s->total==13 && $s->goals==13 && $s->draws==0);
  $this->get('/dashboard?q=Roma')->assertViewHas('stats',fn($s)=>$s->draws==1 && $s->total==1);
  $this->get('/dashboard?q=Juventus')->assertOk()->assertDontSee('id="bars"',false);
 }
 public function test_admin(){
  $this->seed();
  $this->actingAs(User::where('is_admin',true)->firstOrFail())->get('/admin/maintexts')->assertOk()->assertSee('Мои матчи');
 }
}
