<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TipoAcomodacion extends Model
{
    protected $table = "tipos_acomodaciones";
    protected $primaryKey = 'tipo_acomodacion_id';

    protected $fillable = [
        'tipo_id',
        'acomodacion_id',
    ];

    public $timestamps = false;

    public function tipo() : BelongsTo
    {
        return $this->belongsTo(Tipo::class, 'tipo_id', 'tipo_id');
    }

    public function acomodacion() : BelongsTo
    {
        return $this->belongsTo(Acomodacion::class, 'acomodacion_id', 'acomodacion_id');
    }

}
