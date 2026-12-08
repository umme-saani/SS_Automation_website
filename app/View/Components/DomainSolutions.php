<?php

namespace App\View\Components;

use Illuminate\View\Component;

class DomainSolutions extends Component
{
    public $domainSolutions;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($domainSolutions)
    {
        $this->domainSolutions = $domainSolutions;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.domain-solutions');
    }
}
