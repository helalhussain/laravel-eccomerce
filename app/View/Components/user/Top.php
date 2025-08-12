<?php

namespace App\View\Components\user;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Top extends Component
{
    /**
     * Create a new component instance.
     */
    public $pageTitle;
    public $pageDesc;
    public function __construct($pageTitle,$pageDesc)
    {
        $this->pageTitle = $pageTitle;
        $this->pageDesc = $pageDesc;

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.user.top');
    }
}
