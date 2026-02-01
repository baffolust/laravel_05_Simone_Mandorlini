<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{

    public function homepage()
    {

        return view('welcome');
    }

    public function insertReview()
    {

        return view('insert-review');
    }

    public function thankYouReview() 
    {

        return view('review-received');
    }

    public function submitReview(Request $request)
    {


        $name = $request->input('name');
        $email = $request->input('email');
        $message = $request->input('message');

        Mail::to($email)->send(new ContactMail($name, $email, $message));

        return redirect()->route('thanks.review');

    }
}
