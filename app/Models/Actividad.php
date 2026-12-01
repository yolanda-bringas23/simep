<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Actividad extends Model
{
    protected $table = 'actividades';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public function getEstadoActualAttribute(): ?string
    {
        $row = DB::table('grados_avance')
            ->where('actividad', $this->id)
            ->where('activo', 1)
            ->orderByDesc('id')
            ->value('estado');

        return $row ?: '';
    }

    public function getInicio2HumanoAttribute(): string
    {
        return $this->formatearTrimestre($this->inicio2, 'de ');
    }

    public function getFin2HumanoAttribute(): string
    {
        return $this->formatearTrimestre($this->fin2, 'de ');
    }

    private function formatearTrimestre($valor, string $prefijoAnio): string
    {
        if (empty($valor)) {
            return '';
        }
        $trimestre = intdiv((int)$valor, 100);
        $anio = str_pad((string)((int)$valor % 100), 2, '0', STR_PAD_LEFT);
        return "{$trimestre}º trimestre {$prefijoAnio}20{$anio}";
    }
}
