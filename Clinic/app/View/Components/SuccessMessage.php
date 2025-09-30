<?php

namespace App\View\Components;

use Closure;
use GrahamCampbell\ResultType\Success;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SuccessMessage extends Component
{
    /**
     * Create a new component instance.
     */
    public $message=null;
    public function __construct($message=null)
    {
        $this->message=$message ?? session('success');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.success-message',['message'=>$this->message]);
    }
}
