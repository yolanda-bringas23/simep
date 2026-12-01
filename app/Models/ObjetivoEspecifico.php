<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObjetivoEspecifico extends Model
{
    protected $table = 'objetivos_especificos';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public function proyectoRel()
    {
        return $this->belongsTo(Proyecto::class, 'proyecto', 'id');
    }

    public function actividades()
    {
        return $this->hasMany(Actividad::class, 'objetivoEspecifico', 'id');
    }
}
