<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;
use Auth;

class UserStatusCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if (Auth()->user()->status == 'Active') {
                return $next($request);
            }
            if (Auth()->user()->status == 'Inactive' && Auth()->user()->activation_token == '') {
                return redirect()->back()->with(['info' => 'Your account is deactive by admin']);
            }
            if (Auth()->user()->status == 'Inactive' && Auth()->user()->activation_token != '') {
                return redirect()->back()->with(['info' => 'Your account is deactive. Please check your email to activate!']);
            }
        } else {
            Session::put('url.intended', url()->current());
            return redirect()->route('login');
        }
    }
}
