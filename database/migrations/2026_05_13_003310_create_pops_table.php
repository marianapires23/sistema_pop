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
        Schema::create('pops', function (Blueprint $table) {
            $table->id('cd_pop');
            $table->string('Nome_POP', 150);
            $table->integer('Revisao');
            $table->date('Ultima_Revisao');
            $table->date('Proxima_Revisao');
            $table->date('Obsoleto_em')->nullable();
            $table->string('status', 50);
            $table->string('obervacoes');
            $table->string('controle_doc');
            $table->string('treinamentos'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pops');
    }
};
