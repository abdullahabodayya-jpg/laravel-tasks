<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class ApiTest extends TestCase {
    use RefreshDatabase;
    public function test_registration_and_private_user_access(): void {
        $this->getJson('/api/me')->assertUnauthorized();
        $res=$this->postJson('/api/register',['name'=>'API User','email'=>'api@example.test','password'=>'example123','password_confirmation'=>'example123'])->assertCreated();
        $id=$res->json('data.id');$token=$res->json('token');
        $this->withToken($token)->getJson('/api/me')->assertOk()->assertJsonPath('id',$id);
        $other=\App\Models\User::factory()->create();
        $this->withToken($token)->getJson('/api/users/'.$other->id)->assertForbidden();
        $this->withToken($token)->putJson('/api/users/'.$id,['name'=>'Changed'])->assertOk()->assertJsonPath('data.name','Changed');
        $this->withToken($token)->postJson('/api/logout')->assertOk();
    }
}
