<?php

namespace App\Providers;

use TCG\Voyager\Facades\Voyager;
use App\FormFields\GutenbergFormField;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Voyager::addFormField(GutenbergFormField::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        //URL::forceRootUrl(config('app.url'));
        if(config('app.env') === 'production') {
            \URL::forceScheme('https');
        }
    }
}
