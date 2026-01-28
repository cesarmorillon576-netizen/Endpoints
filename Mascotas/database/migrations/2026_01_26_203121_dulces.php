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
        Schema::dropIfExists('Dulces');
        Schema::create('Dulces', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('sabor');
            $table->string('marca');
            $table->string('tipo');
            $table->integer('id_juguete');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Dulces');
    }
};
