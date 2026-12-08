<?php
namespace App\Http\Controllers;
use App\Models\{Order,User,Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class OrderController extends Controller {
    public function index(){ $orders=Order::with('user')->latest()->paginate(10);return view('orders.index',compact('orders')); }
    public function create(){return view('orders.form',['order'=>new Order,'users'=>User::orderBy('name')->get()]);}
    public function store(Request $request){
        $order=Order::create($this->validated($request)+['total_amount'=>0]);
        return redirect()->route('orders.show',$order);
    }
    public function show(Order $order){
        $order->load(['user','items.product']);
        $calculatedTotal=$order->items->sum(fn($item)=>$item->quantity*$item->price);
        return view('orders.show',compact('order','calculatedTotal'));
    }
    public function edit(Order $order){return view('orders.form',['order'=>$order,'users'=>User::orderBy('name')->get()]);}
    public function update(Request $request,Order $order){$order->update($this->validated($request));return redirect()->route('orders.show',$order);}
    public function destroy(Order $order){DB::transaction(function()use($order){$order->items()->delete();$order->delete();});return redirect()->route('orders.index');}
    private function validated(Request $request):array{return $request->validate(['user_id'=>'required|exists:users,id','status'=>'required|in:pending,processing,completed,cancelled']);}
}
