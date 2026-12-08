<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    PageController, IndustryController, LeadFormController, ProductController
};
use Artesaos\SEOTools\Facades\SEOTools;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/login', function () { //Laravel core uses login route
    return redirect()->route('voyager.login');
})->name('login');

Route::group(['prefix' => 'admin', 'middleware' => ['throttle:login','voyager.logoutOtherDevices', 'XssSanitizer']], function () {
    Voyager::routes();
});


Route::get('/', function () {
    //SEOTools::setTitle(setting('site.title'));
    SEOTools::setDescription(setting('site.description'));
    SEOTools::addImages(URL::asset('assets/images/ss-og-image.jpg'));
    return view('home.home');
})->name('home');

Route::get('/{page:slug}', [PageController::class, 'index'])->name('page');
Route::get('industries/{slug}', [IndustryController::class, 'index'])->name('industries');
Route::get('product/{product:slug}', [ProductController::class, 'index'])->name('product');

Route::group(['prefix' => 'laraberg', 'middleware' => ['web', 'auth']], function() {
    Route::apiResource('blocks', 'VanOns\Laraberg\Http\Controllers\BlockController');
    Route::get('oembed', 'VanOns\Laraberg\Http\Controllers\OEmbedController');
});

// File manager routes (/filemanager) are registered by the package, see config/lfm.php

Route::post('/store-lead', [LeadFormController::class,'store'])->middleware('throttle:lead')->name('form.store');
