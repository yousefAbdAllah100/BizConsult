<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Feature; // تأكد من استدعاء الموديل الصحيح

class featuresComponent extends Component
{
    public $features;

    public function __construct()
    {
        // جلب كل الميزات من قاعدة البيانات
        $this->features = Feature::all();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.features-component');
    }
}
