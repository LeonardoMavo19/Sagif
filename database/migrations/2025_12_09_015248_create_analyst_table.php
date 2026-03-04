<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('analyst', function (Blueprint $table) {
            $table->id();
            $table->string('indicador')->unique();
            $table->string('firma')->nullable();
            $table->string('clave'); // Considerar hash para seguridad
            $table->string('nombre')->nullable(); // Añadido: Nombre completo del analista
            $table->string('email')->nullable(); //; Añadido: Email del analista
            $table->string('gerencia')->nullable();
            $table->timestamp('registro_inicio_sesion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('analyst');
    }
};
