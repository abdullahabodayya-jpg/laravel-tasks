<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RelationTest extends TestCase {
    use RefreshDatabase;
    public function test_relationships(): void {
        $this->seed();
        $user=\App\Models\User::firstOrFail();
        $this->assertSame($user->id,$user->seller->user->id);
        $category=\App\Models\Catigore::firstOrFail();
        $this->assertCount(2,$category->products);
        $this->assertSame($category->id,$category->products->first()->category->id);
        $order=\App\Models\Order::firstOrFail();
        $this->assertCount(2,$order->products);
        $this->assertEquals(2,$order->products->firstWhere('name','Notebook')->pivot->quantity);
        $this->get('/')->assertOk()->assertSee('Sample Store');
    }
}
