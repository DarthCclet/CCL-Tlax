<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CaruselCard extends Component
{
    /**
     * Create a new component instance.
     */
    public $nombre;
    public $puesto;
    public $email;
    public $telefono;
    public $horario;
    public $estudios;
    public $imagen;
    public function __construct($nombre, $puesto, $email, $telefono, $horario, $estudios, $imagen)
    {
        //
        $this->nombre = $nombre;
        $this->puesto = $puesto;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->horario = $horario;
        $this->estudios = $estudios;
        $this->imagen = $imagen;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.carusel-card');
    }
}
