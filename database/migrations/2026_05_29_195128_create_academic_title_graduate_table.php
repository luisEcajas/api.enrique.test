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
        Schema::create('academic_title_graduate', function (Blueprint $table) {
            $table->id('id_titulo_egresado'); 
            $table->foreignId('idegresado')->constrained('graduates', 'idegresado')->onDelete('cascade');
            $table->foreignId('idttituloacademico')->constrained('academic_titles', 'idttituloacademico')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_title_graduate');
    }
};
