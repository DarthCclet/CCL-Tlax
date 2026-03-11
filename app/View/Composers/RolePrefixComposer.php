<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class RolePrefixComposer
{
    public function compose(View $view)
    {
        $user = Auth::user();
        $rolePrefix = '';

        if ($user && $user->role) {
            $roleName = $user->role->nombre;

            $rolePrefixes = [
                'administrador' => 'admin',
                'juridico' => 'juridico',
                'notificador' => 'notificador',
                'contador' => 'contador',
                // Agrega más roles y sus prefijos según sea necesario
            ];

            $rolePrefix = $rolePrefixes[$roleName] ?? '';
        }

        $view->with('rolePrefix', $rolePrefix);
    }
}