<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->truncateTable([
            'paises',
            'ciudades',
            'responsabilidades_fiscales',
            'actividades_economicas',
            'regimenes_tributarios',
            // 'hoteles',
            'acomodaciones',
            'tipos',
            'tipos_acomodaciones',
            // 'habitaciones',
        ]);

        $this->call([
            PaisSeeder::class,
            CiudadSeeder::class,
            ResponsabilidadFiscalSeeder::class,
            ActividadEconomicaSeeder::class,
            RegimenTributarioSeeder::class,
            AcomodacionSeeder::class,
            TipoSeeder::class,
            TipoAcomodacionSeeder::class,
        ]);
    }
    
    function truncateTable(array $tables){

        // Desactiva la revisión de llaves foraneas
    	DB::statement('SET FOREIGN_KEY_CHECKS = 0;');

    	foreach ($tables as $table) {
    		// Vaciar la tabla de los registros que tenga
    		DB::table($table)->truncate();
            // Schema::dropIfExists($table);
    	}

    	// Activa la revisión de llaves foraneas
    	DB::statement('SET FOREIGN_KEY_CHECKS = 1;');

    }
}
