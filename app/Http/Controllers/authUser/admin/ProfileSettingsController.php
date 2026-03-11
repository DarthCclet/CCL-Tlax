<?php

namespace App\Http\Controllers\authUser\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileSettingsController extends Controller
{
    public function index()
    {
        $pageTitle = 'Perfil';
        $user = Auth::user();
        return view('AuthUser.pages.admin.profileSettings', compact('pageTitle', 'user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nick' => 'nullable|string|max:255',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->nick = $request->nick;

        // Manejar la imagen
        if ($request->hasFile('imagen')) {
            if ($user->imagen && Storage::disk('public')->exists($user->imagen)) {
                Storage::disk('public')->delete($user->imagen);
            }
            
            $imagePath = $request->file('imagen')->store('usuarios', 'public');
            $user->imagen = $imagePath;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Perfil actualizado correctamente',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'nick' => $user->nick,
                'imagen' => $user->imagen ? asset('storage/' . $user->imagen) : asset('Resoucer/imagen/usuarios-ccltlax/gato_g.jpg'),
                'role' => $user->role->nombre ?? 'Sin rol'
            ]
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => ['required', 'confirmed', Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols()],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'La contraseña actual es incorrecta'
            ], 422);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Contraseña actualizada correctamente'
        ]);
    }
}