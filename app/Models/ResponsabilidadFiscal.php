<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResponsabilidadFiscal extends Model
{
    protected $table = "responsabilidades_fiscales";
    protected $primaryKey = 'responsabilidad_fiscal_id';

    protected $fillable = [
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
