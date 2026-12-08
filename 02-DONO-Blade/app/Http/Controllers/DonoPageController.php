<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DonoPageController extends Controller
{
    public function show(Request $request)
    {
        // The named Blade view comes from the explicitly allowlisted route.
        return view($request->route('viewName'));
    }
}
