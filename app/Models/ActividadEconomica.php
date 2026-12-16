<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActividadEconomica extends Model
{
    protected $table = "actividades_economicas";
    protected $primaryKey = 'actividad_economica_id';

    protected $fillable = [
        'codigo',
        'nombre',
        'activo',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }
}
