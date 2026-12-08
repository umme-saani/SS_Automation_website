<?php

namespace App\Http\Controllers\Voyager;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use TCG\Voyager\Facades\Voyager;
use Illuminate\Support\Facades\Session;
use TCG\Voyager\Http\Controllers\VoyagerAuthController as BaseVoyagerAuthController;
use Illuminate\Contracts\Encryption\DecryptException;

class VoyagerAuthController extends BaseVoyagerAuthController
{

    public function postLogin(Request $request)
    {

        //dd($request->all(),decrypt_form_password($request->password));
        $this->validateLogin($request);

        if(config('voyager.password_encryption')){
            $request->merge(['password' => decrypt_form_password($request->password)]);
        }

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $credentials = $this->credentials($request);

        if ($this->guard()->attempt($credentials, $request->has('remember'))) {
        	$this->setLastSession(); // for Auth::logoutOtherDevices

            $concurrent_session = config('voyager.concurrent_session');
            if(!$concurrent_session){
                $request->session()->flash('alert-type', 'warning');
                $request->session()->flash('message', 'Concurrent sessions not allowed. Session terminated on other devices.');
            }

            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    public function setLastSession(){
        $last_session = Session::getId();
        Session::put('last_session', $last_session);
        Auth::user()->last_session = $last_session;
        Auth::user()->save();
    }
}
