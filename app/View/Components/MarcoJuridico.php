<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MarcoJuridico extends Component
{
    public $nombre;
    public $documento;

    public function __construct($nombre, $documento)
    {
        $this->nombre= $nombre;
        $this->documento= $documento;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.marco-juridico');
    }
}
