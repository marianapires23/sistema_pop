<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    

       public function up(): void {
    Schema::create('applied_trainings', function (Blueprint $table) {
        $table->id('cd_treinamento_aplicados');
        
      
        $table->unsignedBigInteger('cd_pop');
        $table->foreign('cd_pop')->references('cd_pop')->on('pops')->onDelete('cascade');

        $table->unsignedBigInteger('cd_treinamento');
        $table->foreign('cd_treinamento')->references('cd_treinamento')->on('trainings')->onDelete('cascade');
        
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applied_trainings');
    }
};
