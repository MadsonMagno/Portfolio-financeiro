<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistoricosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historicos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('chave');
            $table->string('status')->nullable();
            $table->string('nota_fiscal')->nullable();
            $table->text('comentario')->nullable();
            $table->double('valor_pago',8,2)->nullable();
            $table->date('data_pagamento')->nullable();
            $table->unsignedBigInteger('user_id');
            //$table->foreign('user_id')->refereces('id')->on('users');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historicos');
    }
}
