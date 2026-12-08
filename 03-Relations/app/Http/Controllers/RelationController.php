<?php
namespace App\Http\Controllers;
use App\Models\{User,Catigore,Order};
class RelationController extends Controller {
    public function index() {
        return view('relations',['users'=>User::with('seller')->get(),'categories'=>Catigore::with('products')->get(),'orders'=>Order::with('products')->get()]);
    }
}
