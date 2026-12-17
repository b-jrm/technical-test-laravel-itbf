<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hotel extends Model
{
    protected $table = "hoteles";
    protected $primaryKey = 'hotel_id';

    protected $fillable = [
        'razon_social',
        'correo_electronico',
        'telefono',
        'direccion_fiscal',
        'capacidad_maxima',
        'ciudad_id',
        'responsabilidad_fiscal_id',
        'ciiu_id',
        'regimen_tributario_id',
        'registro_nacional_turismo',
        'activo',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function ciudad() : BelongsTo
    {
        return $this->belongsTo(Ciudad::class, 'ciudad_id', 'ciudad_id');
    }

    public function responsabilidad_fiscal() : BelongsTo
    {
        return $this->belongsTo(ResponsabilidadFiscal::class, 'responsabilidad_fiscal_id', 'responsabilidad_fiscal_id');
    }

    public function actividad_economica() : BelongsTo
    {
        return $this->belongsTo(ActividadEconomica::class, 'ciiu_id', 'ciiu_id');
    }

    public function regimen_tributario() : BelongsTo
    {
        return $this->belongsTo(RegimenTributario::class, 'regimen_tributario_id', 'regimen_tributario_id');
    }

    public function habitaciones(): HasMany
    {
        return $this->hasMany(Habitacion::class, 'hotel_id', 'hotel_id');
    }
}
