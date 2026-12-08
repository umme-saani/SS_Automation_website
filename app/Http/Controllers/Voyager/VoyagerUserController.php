<?php

namespace App\Http\Controllers\Voyager;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use TCG\Voyager\Facades\Voyager;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;

class VoyagerUserController extends \TCG\Voyager\Http\Controllers\VoyagerBaseController
{
    public function profile(Request $request)
    {
        $route = '';
        $dataType = Voyager::model('DataType')->where('model_name', Auth::guard(app('VoyagerGuard'))->getProvider()->getModel())->first();
        if (!$dataType && app('VoyagerGuard') == 'web') {
            $route = route('voyager.users.edit', Auth::user()->getKey());
        } elseif ($dataType) {
            $route = route('voyager.'.$dataType->slug.'.edit', Auth::user()->getKey());
        }

        return Voyager::view('voyager::profile', compact('route'));
    }

    // POST BR(E)AD
    public function update(Request $request, $id)
    {

        //dd($request,$id);
        $user = User::find($id);

        $validatedData = $request->validate([
            'current_password' => [
                ( !Auth::user()->hasRole('admin') ) ? 'required_with:password' : 'sometimes',
                function ($attribute, $value, $fail) use($user, $request) {
                    if(config('voyager.password_encryption')){
                        $value = decrypt_form_password($value);
                    }
                    if( ($request->password) && !Hash::check($value, $user->password)) {
                        $fail('Please enter valid '.$attribute);
                    }
                },
            ],
            'password' => [
                'nullable',
                'different:current_password',
                function ($attribute, $value, $fail) use($user,$request) {
                    if(config('voyager.password_encryption')){
                        $password = decrypt_form_password($request->password);
                        $password_confirmation = decrypt_form_password($request->password_confirmation);
                    }else{
                        $password = $request->password;
                        $password_confirmation = $request->password_confirmation;
                    }
                    //dd($password, $password_confirmation);
                    if($password != $password_confirmation) {
                        $fail('The password confirmation does not match2.');
                    }
                }
            ],
            'email' => [
                'required',
                function ($attribute, $value, $fail) use($user,$request) {
                    if($value != $user->email){ //if user wants to change email
                        $current_password = (string) $request->current_password;
                        if(config('voyager.password_encryption')){
                            $current_password = decrypt_form_password($request->current_password);
                        }
                        if(!Hash::check($current_password, $user->password)) {
                            $fail('To change email, Please enter valid Current password.');
                        }
                    }
                }
            ]
        ]);

        if(config('voyager.password_encryption')){
            if( !Auth::user()->hasRole('admin') )
                $request->merge(['current_password' => decrypt_form_password($request->current_password)]);
            $request->merge(['password' => decrypt_form_password($request->password)]);
            $request->merge(['password_confirmation' => decrypt_form_password($request->password_confirmation)]);
        }

        if (Auth::user()->getKey() == $id) {
            $request->merge([
                'role_id'                              => Auth::user()->role_id,
                'user_belongstomany_role_relationship' => Auth::user()->roles->pluck('id')->toArray(),
            ]);
        }

        $response = parent::update($request, $id);

        return $response;
    }

    /**
     * POST BRE(A)D - Store data.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        if(config('voyager.password_encryption')){
            $request->merge(['password' => decrypt_form_password($request->password)]);
            $request->merge(['password_confirmation' => decrypt_form_password($request->password_confirmation)]);
        }
        
        $validatedData = $request->validate([
            'password' => ['required', 'confirmed'],
            'email' => ['required']
        ]);

        $response = parent::store($request);

        return $response;
    }
    //***************************************
    //                _____
    //               |  __ \
    //               | |  | |
    //               | |  | |
    //               | |__| |
    //               |_____/
    //
    //         Delete an item BREA(D)
    //
    //****************************************

    public function destroy(Request $request, $id)
    {
        $user = Auth::user();
        if(config('voyager.password_encryption')){
            $request->merge(['password' => decrypt_form_password($request->password)]);
        }
        
        $validatedData = Validator::make($request->all(),[
            'password' => [
                'required',
                function ($attribute, $value, $fail) use($user, $request) {
                    if( !Hash::check($value, $user->password) ) {
                        $fail('Please enter valid '.$attribute);
                    }
                },
            ]
        ]);

        $slug = $this->getSlug($request);
        
        if($validatedData->fails()){
            $data  = [
                'message'    => 'Please enter valid Password',
                'alert-type' => 'error',
            ];
            return redirect()->back()->with($data);
        }

        $response = parent::destroy($request, $id);

        return $response;
    }
}
