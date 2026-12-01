<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformeAvance extends Model
{
    protected $table = 'informe_avance';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'proyecto',
        'informe',
    ];
}
