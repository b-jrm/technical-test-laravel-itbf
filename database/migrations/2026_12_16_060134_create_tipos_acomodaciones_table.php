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
        Schema::create('tipos_acomodaciones', function (Blueprint $table) {
            $table->bigIncrements('tipo_acomodacion_id');
            $table->unsignedBigInteger('tipo_id');
            $table->foreign('tipo_id')->references('tipo_id')->on('tipos')->noActionOnUpdate();
            $table->unsignedBigInteger('acomodacion_id');
            $table->foreign('acomodacion_id')->references('acomodacion_id')->on('acomodaciones')->noActionOnUpdate();

            // $table->foreignId('tipo_id')
            //     ->constrained('tipos', 'tipo_id')
            //     ->cascadeOnDelete();

            // $table->foreignId('acomodacion_id')
            //     ->constrained('acomodaciones', 'acomodacion_id')
            //     ->cascadeOnDelete();

            // $table->primary(['tipo_id', 'acomodacion_id']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_acomodaciones');
    }
};
