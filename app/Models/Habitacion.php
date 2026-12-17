<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Habitacion extends Model
{
    protected $table = "habitaciones";
    protected $primaryKey = 'habitacion_id';

    protected $fillable = [
        'hotel_id',
        'cantidad',
        'tipo_acomodacion_id',
        'activo',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function hotel() : BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id', 'hotel_id');
    }
}
