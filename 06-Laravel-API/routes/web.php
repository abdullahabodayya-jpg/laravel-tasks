<?php
use Illuminate\Support\Facades\Route;
Route::get('/',fn()=>response()->json(['message'=>'Laravel REST API demo','register'=>'POST /api/register','login'=>'POST /api/login']));
