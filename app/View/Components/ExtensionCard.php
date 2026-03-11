<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ExtensionCard extends Component
{
    public $icon;
    public $nombre;
    public $numero;
    public function __construct($icon, $nombre, $numero)
    {
        $this->icon = $icon;
        $this->nombre = $nombre;
        $this->numero = $numero;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.extension-card');
    }
}
