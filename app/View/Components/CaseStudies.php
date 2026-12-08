<?php

namespace App\View\Components;

use Illuminate\View\Component;

class CaseStudies extends Component
{
    public $case_studies;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($case_studies)
    {
        $this->case_studies = $case_studies;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.case-studies');
    }
}
