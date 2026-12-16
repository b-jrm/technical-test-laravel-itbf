<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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
            'users',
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
            UserSeeder::class,
        ]);
    }
    
    function truncateTable(array $tables){

    	foreach ($tables as $table) {
    	    DB::statement("ALTER TABLE {$table} DISABLE TRIGGER ALL;");
    		
            DB::table($table)->truncate();

    	    DB::statement("ALTER TABLE {$table} ENABLE TRIGGER ALL;");
    	}

    }
}
