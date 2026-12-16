<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\ResponsabilidadFiscal;

class ResponsabilidadFiscalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ResponsabilidadFiscal::create(["nombre" => "Responsable de IVA"]);
        ResponsabilidadFiscal::create(["nombre" => "Agente Retenedor"]);
        ResponsabilidadFiscal::create(["nombre" => "Gran Contribuyente"]);
    }
}
