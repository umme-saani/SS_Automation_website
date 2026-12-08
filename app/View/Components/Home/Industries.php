<?php

namespace App\View\Components\Home;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Cache;
use App\Models\{Industry};

class Industries extends Component
{
    public $industries;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
        $cacheRememberTime = config('ssautomation.cache_remember');
        $this->industries = Cache::remember('industries', $cacheRememberTime, function() {
            return Industry::where('status', 1)->orderBy('home_order', 'ASC')->get();
        });
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.home.industries');
    }
}
