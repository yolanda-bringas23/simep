<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\GradoAvance;
use App\Models\Proyecto;
use Illuminate\Http\Request;

class AvanceController extends Controller
{
    public function create($id, Request $request)
    {
        if (!session()->has('id')) {
            return redirect()->route('login');
        }

        if ((int) session('tipo') === 6) {
            return response('Acción no permitida', 403);
        }

        $proyecto = Proyecto::with('listaActividades')->findOrFail($id);

        return view('avance_carga', [
            'proyecto' => $proyecto,
            'actSeleccionada' => $request->query('act', ''),
        ]);
    }

    public function storeSimple(Request $request)
    {
        if (!session()->has('id')) {
            return redirect()->route('login');
        }

        if ((int) session('tipo') === 6) {
            return response('Acción no permitida', 403);
        }

        $proyId = $request->input('idProy');
        $estado = $request->input('est');

        $inicio = null;
        $fin = null;
        $justificacion = '';

        if ($estado === 'Finalizada') {
            $inicio = $request->input('inicio') ?: null;
            $fin = $request->input('fin') ?: null;
        } elseif ($estado === 'En ejecución') {
            $inicio = $request->input('inicio') ?: null;
        } elseif ($estado === 'No realizada') {
            $justificacion = (string) $request->input('just', '');
        }

        $fileName = '';
        if ($request->hasFile('fuenteV') && $request->file('fuenteV')->isValid()) {
            $fileName = $request->file('fuenteV')->getClientOriginalName();
        }

        $avance = GradoAvance::create([
            'proyecto'         => $proyId,
            'actividad'        => $request->input('actividad'),
            'fecha'            => date('Y-m-d'),
            'fuenteValidacion' => $fileName,
            'estado'           => $estado,
            'observaciones'    => (string) ($request->input('obs') ?? ''),
            'justificacion'    => $justificacion,
            'usuario'          => session('id'),
            'inicio'           => $inicio,
            'fin'              => $fin,
            'activo'           => 1,
        ]);

        if ($avance) {
            $message = 'Avance registrado con éxito';
            $class = 'alert alert-success';
        } else {
            $message = 'No se pudo registrar el avance';
            $class = 'alert alert-danger';
        }

        if ($request->hasFile('fuenteV') && $request->file('fuenteV')->isValid()) {
            $file = $request->file('fuenteV');
            $ext = strtolower($file->getClientOriginalExtension());
            $allowed = ['jpg', 'pdf', 'docx', 'doc', 'xls', 'xlsx', 'zip', 'rar', 'jpeg', 'png'];

            if (in_array($ext, $allowed, true)) {
                $uploadDir = public_path('fuenteValidacion/' . $proyId);
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $file->move($uploadDir, $fileName);
                $message .= ' - Archivo subido exitosamente';
                $class = 'alert alert-success';
            } else {
                $message = 'Error al subir en archivo: El archivo debe tener alguno de la siguientes extensiones: ' . implode(',', $allowed);
                $class = 'alert alert-danger';
            }
        }

        return redirect()
            ->route('avance.carga', ['id' => $proyId])
            ->with('msg', $message)
            ->with('alert_class', $class);
    }

    public function createMultiple($id)
    {
        if (!session()->has('id')) {
            return redirect()->route('login');
        }

        if ((int) session('tipo') === 6) {
            return response('Acción no permitida', 403);
        }

        $proyecto = Proyecto::with('listaActividades')->findOrFail($id);

        return view('avance_carga_multiple', [
            'proyecto' => $proyecto,
        ]);
    }

    public function storeMultiple(Request $request)
    {
        if (!session()->has('id')) {
            return redirect()->route('login');
        }

        if ((int) session('tipo') === 6) {
            return response('Acción no permitida', 403);
        }

        $proyId = $request->input('idProy');
        $actividadesSeleccionadas = $request->input('act', []);
        $estado = $request->input('est');
        $observaciones = (string) ($request->input('obs') ?? '');

        if (empty($actividadesSeleccionadas)) {
            return redirect()
                ->route('avance.carga', ['id' => $proyId])
                ->with('msg', 'Debe seleccionar al menos una actividad')
                ->with('alert_class', 'alert alert-danger');
        }

        $inicio = null;
        $fin = null;
        $justificacion = '';

        if ($estado === 'Finalizada') {
            $inicio = $request->input('inicio') ?: null;
            $fin = $request->input('fin') ?: null;
        } elseif ($estado === 'En ejecución') {
            $inicio = $request->input('inicio') ?: null;
        } elseif ($estado === 'No realizada') {
            $justificacion = (string) $request->input('just', '');
        }

        $message = '';
        $class = 'alert alert-info';

        if ($request->hasFile('fuenteV') && $request->file('fuenteV')->isValid()) {
            $file = $request->file('fuenteV');
            $fileName = $file->getClientOriginalName();
            $ext = strtolower($file->getClientOriginalExtension());
            $allowed = ['jpg', 'pdf', 'docx', 'doc', 'xls', 'xlsx', 'zip', 'rar', 'jpeg', 'png'];

            if (in_array($ext, $allowed, true)) {
                $creados = true;
                foreach ($actividadesSeleccionadas as $actId) {
                    $avance = GradoAvance::create([
                        'proyecto'         => $proyId,
                        'actividad'        => $actId,
                        'fecha'            => date('Y-m-d'),
                        'fuenteValidacion' => $fileName,
                        'estado'           => $estado,
                        'observaciones'    => $observaciones,
                        'justificacion'    => $justificacion,
                        'usuario'          => session('id'),
                        'inicio'           => $inicio,
                        'fin'              => $fin,
                        'activo'           => 1,
                    ]);
                    if (!$avance) {
                        $creados = false;
                    }
                }

                if ($creados) {
                    $message = 'Avance registrado con éxito';
                    $class = 'alert alert-success';
                } else {
                    $message = 'No se pudo registrar el avance';
                    $class = 'alert alert-danger';
                }

                $uploadDir = public_path('fuenteValidacion/' . $proyId);
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                if ($file->move($uploadDir, $fileName)) {
                    $message .= ' - Archivo subido exitosamente';
                    $class = 'alert alert-success';
                } else {
                    $message .= ' - Error al subir el archivo.';
                    $class = 'alert alert-danger';
                }
            } else {
                $message = 'Error al subir en archivo: El archivo debe tener alguno de la siguientes extensiones: ' . implode(',', $allowed);
                $class = 'alert alert-danger';
            }
        } elseif ($estado === 'No realizada') {
            $creados = true;
            foreach ($actividadesSeleccionadas as $actId) {
                $avance = GradoAvance::create([
                    'proyecto'         => $proyId,
                    'actividad'        => $actId,
                    'fecha'            => date('Y-m-d'),
                    'fuenteValidacion' => '',
                    'estado'           => $estado,
                    'observaciones'    => $observaciones,
                    'justificacion'    => $justificacion,
                    'usuario'          => session('id'),
                    'inicio'           => $inicio,
                    'fin'              => $fin,
                    'activo'           => 1,
                ]);
                if (!$avance) {
                    $creados = false;
                }
            }

            if ($creados) {
                $message = 'Avance registrado con éxito';
                $class = 'alert alert-success';
            } else {
                $message = 'No se pudo registrar el avance';
                $class = 'alert alert-danger';
            }
        } else {
            $message = 'Debe adjuntar una fuente de verificación';
            $class = 'alert alert-danger';
        }

        return redirect()
            ->route('avance.carga', ['id' => $proyId])
            ->with('msg', $message)
            ->with('alert_class', $class);
    }

    public function extensionEstado(Request $request)
    {
        return view('partials.avance_extension_estado', [
            'elegido' => $request->input('elegido'),
        ]);
    }

    public function extensionActividad(Request $request)
    {
        $actividad = Actividad::find($request->input('elegido2'));

        return view('partials.avance_extension_actividad', [
            'actividad' => $actividad,
        ]);
    }

    public function index($id)
    {
        if (!session()->has('id')) {
            return redirect()->route('login');
        }

        $proyecto = Proyecto::findOrFail($id);
        $avances = GradoAvance::with('actividadRel')
            ->where('proyecto', $id)
            ->where('activo', 1)
            ->orderByDesc('fecha')
            ->get();

        return view('avances_cargados', [
            'proyecto' => $proyecto,
            'avances' => $avances,
            'soloLectura' => false,
        ]);
    }

    public function indexReadOnly($id)
    {
        if (!session()->has('id')) {
            return redirect()->route('login');
        }

        $proyecto = Proyecto::findOrFail($id);
        $avances = GradoAvance::with('actividadRel')
            ->where('proyecto', $id)
            ->where('activo', 1)
            ->orderByDesc('fecha')
            ->get();

        return view('avances_cargados', [
            'proyecto' => $proyecto,
            'avances' => $avances,
            'soloLectura' => true,
        ]);
    }

    public function destroy($idProy, $idAv)
    {
        if (!session()->has('id')) {
            return redirect()->route('login');
        }

        $avance = GradoAvance::where('id', $idAv)
            ->where('proyecto', $idProy)
            ->first();

        if ($avance && $avance->update(['activo' => 0])) {
            $message = 'Avance eliminado con éxito';
            $class = 'alert alert-success';
        } else {
            $message = 'No se pudo eliminar el avance';
            $class = 'alert alert-danger';
        }

        return redirect()
            ->route('avances.cargados', ['id' => $idProy])
            ->with('msg', $message)
            ->with('alert_class', $class);
    }
}
