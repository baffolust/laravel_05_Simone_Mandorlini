<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    
    public function homepage(){

        return view('welcome');
    }

    public function insertReview(){

        return view('insert-review');
    }

    public function submitReview(Request $request){

            
    
    dd($request);

    }
}
