<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradoAvance extends Model
{
    protected $table = 'grados_avance';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'proyecto',
        'actividad',
        'fecha',
        'fuenteValidacion',
        'estado',
        'observaciones',
        'justificacion',
        'usuario',
        'inicio',
        'fin',
        'activo',
    ];

    public function actividadRel()
    {
        return $this->belongsTo(Actividad::class, 'actividad', 'id');
    }

    public function usuarioRel()
    {
        return $this->belongsTo(Usuario::class, 'usuario', 'id');
    }
}
