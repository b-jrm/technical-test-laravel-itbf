<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

use App\Models\Pais;
use App\Models\Ciudad;

class CiudadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colombia = Pais::where('nombre', 'Colombia')->firstOrFail();

        // Consulta DIVIPOLA - DANE
        // $response = Http::timeout(60)
        //     ->get('https://www.datos.gov.co/resource/gdxc-w37w.json', [
        //         '$limit' => 100,
        //         '$order' => 'nom_mpio',
        //     ]);

        // $response->throw();

        // $municipios = $response->json();

        $municipios = [
            [ 'nom_mpio' => 'BOGOTÁ D.C' ],
            [ 'nom_mpio' => 'MEDELLÍN' ],
            [ 'nom_mpio' => 'BUCARAMANGA' ],
            [ 'nom_mpio' => 'BOLÍVAR' ],
            [ 'nom_mpio' => 'IBAGUE' ],
        ];

        foreach ($municipios as $item) {

            // $tipo = mb_strtolower(trim($item['tipo_municipio'] ?? ''));

            // if (!in_array($tipo, ['municipio', 'isla'])) continue;

            // $nombre = trim($item['nom_mpio']);

            // if (empty($nombre)) continue;

            Ciudad::updateOrCreate(
                [
                    'nombre' => $item['nom_mpio'],
                    'pais_id' => $colombia->pais_id,
                ],
                [
                    'activo' => true,
                ]
            );
        }
    }
}
