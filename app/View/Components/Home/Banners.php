<?php

namespace App\View\Components\Home;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Cache;
use App\Models\{HomeBanner};

class Banners extends Component
{
    public $home_banners;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
        $cacheRememberTime = config('ssautomation.cache_remember');
        $this->home_banners = Cache::remember('home_banners', $cacheRememberTime, function() {
            return HomeBanner::where('status', 1)->orderBy('order', 'ASC')->get();
        });
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.home.banners');
    }
}
