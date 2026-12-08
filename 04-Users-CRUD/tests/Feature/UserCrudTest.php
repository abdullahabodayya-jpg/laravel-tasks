<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class UserCrudTest extends TestCase {
    use RefreshDatabase;
    public function test_crud(): void {
        $this->post('/users',[])->assertSessionHasErrors(['name','email','password']);
        $this->post('/users',['name'=>'Alex','email'=>'alex@example.test','password'=>'example123','password_confirmation'=>'example123'])->assertRedirect('/users');
        $user=\App\Models\User::firstOrFail();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('example123',$user->password));
        $this->get('/users/'.$user->id)->assertOk()->assertSee('Alex');
        $this->put('/users/'.$user->id,['name'=>'Edited','email'=>$user->email])->assertRedirect('/users');
        $this->assertDatabaseHas('users',['name'=>'Edited']);
        $this->delete('/users/'.$user->id)->assertRedirect('/users');
        $this->assertDatabaseMissing('users',['id'=>$user->id]);
    }
}
