<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Tipo;
use App\Models\Acomodacion;
use App\Models\TipoAcomodacion;

class TipoAcomodacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rules = [
            'Estandar' => [ 'Sencilla', 'Doble' ],
            'Junior' => [ 'Triple', 'Cuádruple' ],
            'Suite' => [ 'Sencilla', 'Doble', 'Triple' ]
        ];

        foreach($rules as $tipo => $acomodaciones){
            $data_tipo = Tipo::where('nombre', $tipo)->firstOrFail();

            if( !isset($data_tipo) ) continue;

            foreach($acomodaciones as $acomodacion){

                $data_acomodacion = Acomodacion::where('nombre', $acomodacion)->firstOrFail();

                if( !isset($data_acomodacion) ) continue;

                TipoAcomodacion::updateOrCreate(
                    [
                        'tipo_id' => $data_tipo->tipo_id,
                        'acomodacion_id' => $data_acomodacion->acomodacion_id,
                    ]
                );
            }
        }
    }
}
