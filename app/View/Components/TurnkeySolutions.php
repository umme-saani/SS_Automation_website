<?php

namespace App\View\Components;

use Illuminate\View\Component;

class TurnkeySolutions extends Component
{
    public $turnkeySolutions;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($turnkeySolutions)
    {
        $this->turnkeySolutions = $turnkeySolutions;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.turnkey-solutions');
    }
}
