<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{User, Catigore, Order};
class DatabaseSeeder extends Seeder {
    public function run(): void {
        $user=User::factory()->create(['name'=>'Training Seller','email'=>'seller@example.test']);
        $user->seller()->create(['store_name'=>'Sample Store','phone'=>'0790000000']);
        $category=Catigore::create(['name'=>'Accessories','description'=>'Training category','status'=>true]);
        $book=$category->products()->create(['name'=>'Notebook','description'=>'A5','quantity'=>20,'price'=>4.50]);
        $pen=$category->products()->create(['name'=>'Pen','description'=>'Black','quantity'=>30,'price'=>2.00]);
        $order=Order::create([]);
        $order->products()->attach([$book->id=>['quantity'=>2],$pen->id=>['quantity'=>1]]);
    }
}
