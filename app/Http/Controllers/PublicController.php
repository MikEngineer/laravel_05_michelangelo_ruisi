<?php

namespace App\Http\Controllers;

use App\Mail\TestMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{

    public function homepage() {
        return view('welcome');
    }
    public function contactUs() {
        return view('contactUs');
    }

    public function submit(Request $request){
        $name = $request->input('name');
        $mail = $request->input('mail');
        $message = $request->input('message');


        Mail::to($mail)->send(new TestMail($name, $mail, $message));
        return redirect()->back()->with('success','Form inviato con successo!');
    }
    

}
