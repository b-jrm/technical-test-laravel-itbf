<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tipo extends Model
{
    protected $table = "tipos";
    protected $primaryKey = 'tipo_id';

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

    public function acomodaciones(): BelongsToMany
    {
        return $this->belongsToMany(
            Acomodacion::class,
            'tipos_acomodaciones',
            'tipo_id',
            'acomodacion_id',
            'tipo_id',
            'acomodacion_id'
        );
    }
}
