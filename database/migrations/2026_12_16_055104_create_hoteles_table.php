<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hoteles', function (Blueprint $table) {
            $table->bigIncrements('hotel_id');
            $table->string('razon_social', 150);
            $table->string('correo_electronico', 150);
            $table->string('telefono', 15);
            $table->string('direccion_fiscal', 150);
            $table->integer('capacidad_maxima');
            $table->unsignedBigInteger('ciudad_id');
            $table->foreign('ciudad_id')->references('ciudad_id')->on('ciudades')->noActionOnUpdate();
            $table->unsignedBigInteger('responsabilidad_fiscal_id')->nullable();
            $table->foreign('responsabilidad_fiscal_id')->references('responsabilidad_fiscal_id')->on('responsabilidades_fiscales')->noActionOnUpdate();
            $table->unsignedBigInteger('ciiu_id')->nullable();
            $table->foreign('ciiu_id')->references('ciiu_id')->on('actividades_economicas')->noActionOnUpdate();
            $table->unsignedBigInteger('regimen_tributario_id')->nullable();
            $table->foreign('regimen_tributario_id')->references('regimen_tributario_id')->on('regimenes_tributarios')->noActionOnUpdate();
            $table->string('registro_nacional_turismo', 150)->nullable();
            $table->boolean('activo')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hoteles');
    }
};
