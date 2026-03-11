<?php

namespace App\Http\Controllers\public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class loginController extends Controller
{
    // Mostrar formulario de login
    public function index()
    {
        // Si ya está autenticado, redirigir según su rol
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }

        return view('Client.pages.login');
    }

    // Procesar el login
    public function login(Request $request)
    {
        // Validar los datos
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6'
        ], [
            'email.required' => 'El correo electrónico es obligatorio',
            'email.email' => 'Ingresa un correo electrónico válido',
            'password.required' => 'La contraseña es obligatoria',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Intentar autenticar
        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return response()->json([
                'success' => true,
                'message' => 'Inicio de sesión exitoso',
                'redirect' => $this->getRedirectUrl()
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Las credenciales no coinciden con nuestros registros'
        ], 401);
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('Inicio-Sesion')->with('success', 'Sesión cerrada correctamente');
    }

    // Redireccionar según el rol del usuario
    private function redirectBasedOnRole()
    {
        $user = Auth::user();

        if ($user->hasRole('administrador')) {
            return redirect()->route('admin-index');
        } else if ($user->hasRole('juridico')) {
            return redirect()->route('juridico-documents');
        } else if ($user->hasRole('notificador')) {
            return redirect()->route('notificador-documents');
        } else if ($user->hasRole('contador')) {
            return redirect()->route('contador-documents');
        }
 
        // rutas de prueba
        return redirect()->route('Inicio'); // Ruta por defecto
    }

    // Obtener URL de redirección según el rol
    private function getRedirectUrl()
    {
        $user = Auth::user();

        if ($user->hasRole('administrador')) {
            return route('admin-index');
        } else if ($user->hasRole('juridico')) {
            return route('juridico-documents');
        } else if ($user->hasRole('notificador')) {
            return route('notificador-documents');
        } else if ($user->hasRole('contador')) {
            return route('contador-documents');
        }

        return route('Inicio');
    }

    public function acceptTerms(Request $request)
    {
        $request->session()->put('terms_accepted', true);
        return response()->json(['success' => true]);
    }

    public function checkTerms(Request $request)
    {
        return response()->json([
            'accepted' => $request->session()->has('terms_accepted')
        ]);
    }
}