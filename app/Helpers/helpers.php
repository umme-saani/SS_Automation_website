<?php

use App\Models\MenuItem;
use App\Models\Menu;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

if (!function_exists('render_voyager_menu')) {
    function render_voyager_menu($menuName, $type = null, array $options = [])
    {
        return \App\Models\Menu::display($menuName, $type, $options);
    }
}

if (!function_exists('get_current_route_name')) {
    function get_current_route_name()
    {
        return !empty(request()->route()) ? request()->route()->getName() : '';
    }
}

if (!function_exists('bodyClass')) {
    function bodyClass() {

        if ( request()->route() != null ) {

            $classNames = '';
            $currentRouteName = request()->route()->getName();

            switch ( $currentRouteName ) {
                case 'home':
                    $classNames = 'page-front';
                    break;
                case 'thank_you':
                    $classNames = 'page-thankyou';
                    break;
                case 'payment.status':
                    $classNames = 'no-banner';
                    break;
                case 'cart.index':
                    $classNames = 'cart-bg';
                    break;

                default:
                    $classNames = '';
                    break;
            }

            return $classNames;
        }
    }
}


function bread_crumbs() {
    $url = Request::segment(1);
    
        
    // $base_url = config('app.url');
    // $url = str_replace($base_url, '', $url);
    //$position = strcmp($url, $base_url);
    
    // $parameters = MenuItem::whereJsonContains('parameters->page', $url)->first();

    // dd($parameters);


    
    

    // $test = json_decode($parameters);
    // dd($test);
    

    
    $child_menu = MenuItem::whereNotNull('parent_id')->whereJsonContains('parameters->page', $url)->where('menu_id', 2)->orderBy('order','ASC')->get()->toArray();

    
    
    
    
    if(count($child_menu) > 0){
      $parent_id = $child_menu[0]['parent_id'];
      $i = 1;
      $crumbs[$i]['active'] = $child_menu;
    //   dd($crumbs);
      while ($parent_id != NULL) {
          $i--;
          $child_menu = MenuItem::where('parent_id', $parent_id)->orderBy('order','ASC')->get()->toArray();
          $parent_menu = MenuItem::where('id', $child_menu[0]['parent_id'])->orderBy('order','ASC')->get()->toArray();
          //dd($parent_menu);
          $crumbs[$i]['parent'] = $parent_menu;
          $crumbs[$i]['child'] = $child_menu;
          //dd($crumbs);
          $parent_id = $parent_menu[0]['parent_id'];
      }
      $i--;
      ksort($crumbs);
      //dd($crumbs);
      return $crumbs;
    }
  }

if (!function_exists('decrypt_form_password')) {
    /**
     * Decrypts a password field encrypted in the browser (assets/js/lib/encrypt.js).
     */
    function decrypt_form_password($value)
    {
        $key = base64_decode(Str::after(config('voyager.password_encryption_key'), 'base64:'));

        try {
            return (new Encrypter($key, 'AES-256-CBC'))->decryptString((string) $value);
        } catch (DecryptException $e) {
            throw ValidationException::withMessages(['password' => __('auth.failed')]);
        }
    }
}
