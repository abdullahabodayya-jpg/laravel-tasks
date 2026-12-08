<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RelationController;
Route::get('/',[RelationController::class,'index']);
