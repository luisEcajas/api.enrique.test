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
   Schema::create('cities', function (Blueprint $table) {
    $table->id('idciudad');
    $table->string('nombre', 45);


    $table->unsignedBigInteger('iddepartamento');
    $table->foreign('iddepartamento')->references('iddepartamento')->on('departments')->onDelete('cascade');

    $table->timestamps();
});
    }

    
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
