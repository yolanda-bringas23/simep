<?php

namespace App\Http\Controllers;

use App\Models\Usuario;

class MainController extends Controller
{
    public function index()
    {
        if (!session()->has('id')) {
            return redirect()->route('login');
        }

        $user = Usuario::with('proyectos')->findOrFail(session('id'));

        return view('main', [
            'user'      => $user,
            'proyectos' => $user->proyectos,
        ]);
    }
}