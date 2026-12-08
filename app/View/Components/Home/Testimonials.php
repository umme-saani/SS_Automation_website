<?php

namespace App\View\Components\Home;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Cache;
use App\Models\{Testimonial};

class Testimonials extends Component
{
    public $home_testimonials;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
        $cacheRememberTime = config('ssautomation.cache_remember');
        //cache::forget('home.testimonials');
        $this->home_testimonials = Cache::remember('home.testimonials', $cacheRememberTime, function() {
            return Testimonial::where('status', 1)->where('display_on_home', 1)->orderBy('order', 'ASC')->get();
        });
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.home.testimonials');
    }
}
