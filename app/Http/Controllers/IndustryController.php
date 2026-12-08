<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndustryController extends Controller
{
    //
    public function index(Request $request){
        return $request->slug;
    }
}
