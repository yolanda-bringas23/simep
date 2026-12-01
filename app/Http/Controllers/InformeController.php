<?php

namespace App\Http\Controllers;

use App\Models\InformeAvance;
use App\Models\Proyecto;

class InformeController extends Controller
{
    public function index($id)
    {
        if (!session()->has('id')) {
            return redirect()->route('login');
        }

        $proyecto = Proyecto::findOrFail($id);
        $informe = InformeAvance::find($id);

        return view('informes_cargados', [
            'proyecto' => $proyecto,
            'informe' => $informe,
        ]);
    }
}
