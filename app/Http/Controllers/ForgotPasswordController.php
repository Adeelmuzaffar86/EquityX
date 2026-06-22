<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Str;
use Mail;
use Hash;

class ForgotPasswordController extends Controller
{
    function forgot_password_form() {
        return view('forgot_password_form');
    }
    function forgot_password_form_post(Request $request) {
        $user = User::where('email' , $request->email)->first();
        // dd($user);
        if ($user) {
            $password_reset_token = Str::random('99');
            // dd($password_reset_token);
            $user->update([
                'remember_token' => $password_reset_token,
            ]);
            $password_reset_route = route('password_reset_form',['email' => $user->email , 'token' => $password_reset_token]);
            // dd($password_reset_route);
            $body = "<p>Dear ".$user->user_info->first_name.",</p>
            <p>We received a request to reset the password for your account. If you did not make this request, you can ignore this email.</p>
            <p>To reset your password, please click on the following link:</p>
            <p><a href=".$password_reset_route.">Reset Password</a></p>
            <p>Please note that this link is only valid for only one time.</p>
            <p>Thank you,<br>
                EquityX</p>";
            Mail::send('email', ['body' => $body], function($message) use($request){
                $message->to($request->email)->subject("Password Reset Link");
            });
            return redirect()->route('home')->with(['success' => 'Email sent successfully!']);
        } else {
            return redirect()->back()->with(['error' => 'Email not found'])->withInput();
        }
    }
    function password_reset_form(Request $request,$email,$token) {
        // dd($token);
        $user = User::where('email' , $email)->first();
        if ($user->remember_token == $token) {
            // dd("token confirmed");
            $user->update([
                'remember_token' => '',
            ]);
            $email = $user->email;
             return view('password_reset_form',compact('email'));
        } else {
            return redirect()->route('home')->with(['error' => 'Token mismatch']);
        }
    }
    function password_reset_form_post(Request $request,$email) {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);
        $user = User::where('email' , $email)->first();
        $user->update([
            'password' => Hash::make($request->password),
        ]);
         return redirect()->route('login')->with(['success' => 'Password updated successfully.']);
    }
}
