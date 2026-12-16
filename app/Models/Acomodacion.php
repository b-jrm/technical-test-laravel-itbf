<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Acomodacion extends Model
{
    protected $table = "acomodaciones";
    protected $primaryKey = 'acomodacion_id';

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

    public function tipos(): BelongsToMany
    {
        return $this->belongsToMany(
            Tipo::class,
            'tipos_acomodaciones',
            'acomodacion_id',
            'tipo_id',
            'acomodacion_id',
            'tipo_id'
        );
    }
}
