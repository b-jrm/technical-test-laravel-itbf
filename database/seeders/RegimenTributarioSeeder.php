<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\RegimenTributario;

class RegimenTributarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RegimenTributario::create(["nombre" => "Régimen Ordinario"]);
        RegimenTributario::create(["nombre" => "Régimen Simple de Tributación"]);
        RegimenTributario::create(["nombre" => "No Responsable de IVA)"]);
    }
}
