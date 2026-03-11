<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AcuerdosCard extends Component
{
    public $numero;
    public $des;
    public $documento;

    public function __construct($numero, $des, $documento)
    {
        $this->numero = $numero;
        $this->des = $des;
        $this->documento = $documento;
    }



    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.acuerdos-card');
    }
}
