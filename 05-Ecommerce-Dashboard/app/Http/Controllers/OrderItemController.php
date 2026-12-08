<?php
namespace App\Http\Controllers;
use App\Models\{Order,OrderItem,Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class OrderItemController extends Controller {
    public function create(Order $order){return view('orders.item-form',['order'=>$order,'item'=>new OrderItem,'products'=>Product::orderBy('name')->get()]);}
    public function store(Request $request,Order $order){
        $data=$this->validated($request);
        DB::transaction(function()use($order,$data){$data['price']=Product::findOrFail($data['product_id'])->price;$order->items()->create($data);$order->recalculate();});
        return redirect()->route('orders.show',$order);
    }
    public function show(Order $order,OrderItem $item){$this->check($order,$item);return redirect()->route('orders.show',$order);}
    public function edit(Order $order,OrderItem $item){$this->check($order,$item);return view('orders.item-form',['order'=>$order,'item'=>$item,'products'=>Product::orderBy('name')->get()]);}
    public function update(Request $request,Order $order,OrderItem $item){
        $this->check($order,$item);$data=$this->validated($request);
        DB::transaction(function()use($order,$item,$data){if((int)$data['product_id']!==(int)$item->product_id)$data['price']=Product::findOrFail($data['product_id'])->price;$item->update($data);$order->recalculate();});
        return redirect()->route('orders.show',$order);
    }
    public function destroy(Order $order,OrderItem $item){$this->check($order,$item);DB::transaction(function()use($order,$item){$item->delete();$order->recalculate();});return redirect()->route('orders.show',$order);}
    private function check(Order $order,OrderItem $item):void{abort_unless((int)$item->order_id===(int)$order->id,404);}
    private function validated(Request $request):array{return $request->validate(['product_id'=>'required|exists:products,id','quantity'=>'required|integer|min:1|max:999']);}
}
