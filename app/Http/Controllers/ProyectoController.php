<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;

class ProyectoController extends Controller
{
    public function show($id)
    {
        if (!session()->has('id')) {
            return redirect()->route('login');
        }

        $proyecto = Proyecto::with(['listaObjetivosEspecificos.actividades', 'listaIndicadores'])
            ->findOrFail($id);

        return view('proyecto', [
            'proyecto' => $proyecto,
            'userType' => (int) session('tipo'),
        ]);
    }
}
