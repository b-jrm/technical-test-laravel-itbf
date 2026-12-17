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
        Schema::create('habitaciones', function (Blueprint $table) {
            $table->bigIncrements('habitacion_id');
            $table->unsignedBigInteger('hotel_id');
            $table->foreign('hotel_id')->references('hotel_id')->on('hoteles')->noActionOnUpdate();
            $table->string('cantidad', 150);
            $table->unsignedBigInteger('tipo_acomodacion_id');
            $table->foreign('tipo_acomodacion_id')->references('tipo_acomodacion_id')->on('tipos_acomodaciones')->noActionOnUpdate();
            $table->boolean('activo')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habitaciones');
    }
};
