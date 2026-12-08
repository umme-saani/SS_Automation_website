<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class VoyagerLogoutOtherDevices
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if(Auth::user() != null){
            if(Session::get('last_session') != Auth::user()->last_session){
               Auth::logout();
               return redirect(url('admin/login'));
            }
        }
        return $next($request);
    }
}
