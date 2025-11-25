<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use App\Models\Service;
use Illuminate\View\Component;

class frontservices extends Component
{
   public $services;
    public function __construct()
    {
        $this->services=Service::all();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.frontservices');
    }
}
