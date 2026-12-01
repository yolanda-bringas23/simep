<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'user' => 'required',
            'pass' => 'required',
        ]);

        // Misma consulta exacta de dbLogin.php (sensible a mayúsculas/minúsculas)
        $user = Usuario::where('username', trim($request->user))
                       ->whereRaw('password = BINARY ?', [trim($request->pass)])
                       ->first();

        if ($user && in_array((int)$user->tipo, [1, 5, 6], true)) {
            $request->session()->regenerate();
            session([
                'id'      => $user->id,
                'usuario' => $user->username,
                'tipo'    => (int)$user->tipo,
            ]);
            return redirect()->route('main');
        }

        return back()->withErrors(['login' => 'Usuario o contraseña incorrectos, o sin permisos de acceso.']);
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login');
    }
}