<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('graduates', function (Blueprint $table) {
            $table->id('idegresado'); // Llave primaria
            $table->string('nombre', 55);
            $table->string('telefono', 50);
            $table->string('correo', 60);

            // Llave foranea para conectar con la tabla de ciudad
            $table->foreignId('idciudad')->constrained('cities', 'idciudad')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('graduates');
    }
};
