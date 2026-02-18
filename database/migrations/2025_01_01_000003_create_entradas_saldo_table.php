<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entradas_saldo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operadora_id')->constrained('operadoras');
            $table->decimal('monto', 10, 2);
            $table->string('referencia', 100)->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entradas_saldo');
    }
};
