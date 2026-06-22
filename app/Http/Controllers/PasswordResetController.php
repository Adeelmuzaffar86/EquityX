<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Mail;

class PasswordResetController extends Controller
{
    function password_reset() {
        return view('password_reset');
    }
    function password_reset_post(Request $request) {
        // dd($request->all());
        $request->validate([
            'email' => 'required',
        ]);
        $token = Str::random(128);
        $password_reset_route = route('password_reset_form',['email' => $request->email , 'token' => $token]);
        $body = "<h3><b>Password Reset</b></h3>
                <a href=".$password_reset_route.">Reset Password</a>
        ";
      Mail::send('email', ['body' => $body], function($message) use($request){
            $message->to($request->email)->subject("Password Reset");
        });
    }
    function password_reset_form(Request $request, $email, $token) {
        dd($email);
    }
}
