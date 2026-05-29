<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
    $table->id('iddepartamento');
    $table->string('nombre', 45);


    $table->unsignedBigInteger('idpais');
    $table->foreign('idpais')->references('idpais')->on('countries')->onDelete('cascade');

    $table->timestamps();
});
    }

    
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
