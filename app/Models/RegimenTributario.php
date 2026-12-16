<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegimenTributario extends Model
{
    protected $table = "regimenes_tributarios";
    protected $primaryKey = 'regimen_tributario_id';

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
