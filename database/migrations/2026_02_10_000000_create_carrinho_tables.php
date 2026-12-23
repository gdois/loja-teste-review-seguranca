<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->unsignedBigInteger('preco_centavos');
            $table->unsignedInteger('estoque')->default(0);
            $table->timestamps();
        });
        Schema::create('cupons', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 40)->unique();
            $table->string('tipo');
            $table->unsignedInteger('valor');
            $table->unsignedInteger('limite_usos');
            $table->unsignedInteger('usos')->default(0);
            $table->timestamp('expira_em');
            $table->timestamps();
        });
        Schema::create('itens_carrinho', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->index();
            $table->foreignId('pedido_id')->nullable()->constrained();
            $table->foreignId('produto_id')->constrained();
            $table->integer('quantidade');
            $table->unsignedBigInteger('preco_centavos');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_carrinho');
        Schema::dropIfExists('cupons');
        Schema::dropIfExists('produtos');
    }
};
