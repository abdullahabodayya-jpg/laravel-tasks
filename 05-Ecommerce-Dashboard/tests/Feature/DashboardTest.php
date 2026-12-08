<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class DashboardTest extends TestCase {
    use RefreshDatabase;
    public function test_dashboard_and_order_items(): void {
        $this->seed();
        $this->get('/')->assertOk();
        foreach(['users','products','categories','sellers','orders'] as $module) $this->get('/'.$module)->assertOk();
        $user=\App\Models\User::firstOrFail();
        $product=\App\Models\Product::firstOrFail();
        $this->post('/orders',['user_id'=>$user->id,'status'=>'pending'])->assertRedirect();
        $order=\App\Models\Order::latest('id')->firstOrFail();
        $url='/orders/'.$order->id.'/items';
        $this->post($url,['product_id'=>$product->id,'quantity'=>2])->assertRedirect();
        $item=$order->items()->firstOrFail();
        $this->assertEqualsWithDelta(2*(float)$product->price,(float)$order->fresh()->total_amount,0.01);
        $this->put($url.'/'.$item->id,['product_id'=>$product->id,'quantity'=>3])->assertRedirect();
        $this->assertEqualsWithDelta(3*(float)$product->price,(float)$order->fresh()->total_amount,0.01);
        $this->delete($url.'/'.$item->id)->assertRedirect();
        $this->assertEquals(0,(float)$order->fresh()->total_amount);
        $this->get('/orders/'.$order->id)->assertOk();
    }
    public function test_category_image_upload_and_remove(): void {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->post('/categories',['title'=>'Gifts','image'=>\Illuminate\Http\UploadedFile::fake()->image('gift.png')])->assertRedirect();
        $category=\App\Models\Category::firstOrFail();
        $old=$category->image;
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($old);
        $this->put('/categories/'.$category->id,['title'=>'Gifts','remove_image'=>1])->assertRedirect();
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($old);
        $this->assertNull($category->fresh()->image);
    }
}
