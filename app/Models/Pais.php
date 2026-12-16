<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pais extends Model
{
    protected $table = "paises";
    protected $primaryKey = 'pais_id';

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

    public function ciudades(): HasMany
    {
        return $this->hasMany(Ciudad::class, 'pais_id', 'pais_id');
    }
}
