<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = 'proyectos';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public function usuarios()
    {
        return $this->belongsToMany(Usuario::class, 'usuario_x_proyecto', 'proyecto', 'usuario');
    }

    public function listaObjetivosEspecificos()
    {
        return $this->hasMany(ObjetivoEspecifico::class, 'proyecto', 'id');
    }

    public function listaIndicadores()
    {
        return $this->hasMany(Indicador::class, 'proyecto', 'id');
    }

    public function listaActividades()
    {
        return $this->hasMany(Actividad::class, 'proyecto', 'id');
    }
}
