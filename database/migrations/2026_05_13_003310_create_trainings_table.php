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
        Schema::create('trainings', function (Blueprint $table) {
            $table->id('cd_treinamento');
$table->string('colaborador', 100);
$table->string('mes', 30);
$table->date('data_de_integracao');
$table->date('prazo_de_integracao');
$table->string('status', 50);
$table->string('Setor', 100);
$table->string('Cargo', 100);
$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};
