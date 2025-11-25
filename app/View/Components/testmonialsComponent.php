<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use App\Models\Testmonials;
use Illuminate\View\Component;

class testmonialsComponent extends Component
{
    public $testmonials;
    public function __construct()
    {
        $this->testmonials=Testmonials::all();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.testmonials-component');
    }
}
