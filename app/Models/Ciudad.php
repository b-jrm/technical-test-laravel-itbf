<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ciudad extends Model
{
    protected $table = "ciudades";
    protected $primaryKey = 'ciudad_id';

    protected $fillable = [
        'nombre',
        'pais_id',
        'activo',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function pais() : BelongsTo
    {
        return $this->belongsTo(Pais::class, 'pais_id', 'pais_id');
    }
}
