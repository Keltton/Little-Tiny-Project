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
        Schema::create('movimentacoes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
          
            $table->foreignId('veiculos_id')->constrained();
            $table->foreignId('motoristas_id')->constrained();
            $table->foreignId('vigia_saida_id')->constrained('users');
            $table->foreignId('vigia_chegada_id')->nullable()->constrained('users');
           
            $table->dateTime('hora_saida');
            $table->string('destino');
            $table->text('obs_saida')->nullable();

            $table->dateTime('hora_chegada')->nullable();
            $table->text('obs_chegada')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentacoes');
    }
};
