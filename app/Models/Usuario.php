<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'username', 'password', 'nombre', 'apellido', 'email', 'tipo', 'descripcion'
    ];

    public function getNombreCompletoAttribute(): string
    {
        return $this->nombre . ', ' . $this->apellido;
    }

    public function proyectos()
    {
        return $this->belongsToMany(Proyecto::class, 'usuario_x_proyecto', 'usuario', 'proyecto');
    }
}
