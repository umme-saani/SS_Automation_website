<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Milestones extends Component
{
    public $milestones;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($milestones)
    {
        $this->milestones = $milestones;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.milestones');
    }
}
