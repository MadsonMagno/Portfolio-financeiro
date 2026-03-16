<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRepassesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('repasses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('chave');
            $table->string('CD_REPASSE')->nullable();
            $table->string('CD_ATENDIMENTO')->nullable();
            $table->string('PACIENTE')->nullable();
            $table->string('UNID_INT')->nullable();
            $table->string('LEITO')->nullable();
            $table->string('CD_PRO_FAT')->nullable();
            $table->string('CD_LANCAMENTO')->nullable();
            $table->string('PROCEDIMENTO')->nullable();
            $table->string('DT_ATENDIMENTO')->nullable();
            $table->string('DT_LANCAMENTO')->nullable();
            $table->string('HR_LANCAMENTO')->nullable();
            $table->string('REPASSE')->nullable();
            $table->string('QT_LANCAMENTO')->nullable();
            $table->string('VL_FATURADO_INT')->nullable();
            $table->string('CD_REMESSA')->nullable();
            $table->string('CD_CONVENIO')->nullable();
            $table->string('CONVENIO')->nullable();
            $table->string('CD_PRESTADOR')->nullable();
            $table->string('PRESTADOR')->nullable();
            $table->string('CD_ATI_MED')->nullable();
            $table->string('DS_ATI_MED')->nullable();
            $table->string('CD_PRESTADOR_REPASSE')->nullable();
            $table->string('NM_PRESTADOR')->nullable();
            $table->string('CD_REG_FAT')->nullable();
            $table->string('ABERTURA')->nullable();
            $table->string('FECHAMENTO')->nullable();
            $table->string('COMPETENCIA')->nullable();
            $table->string('DATA_REPASSE')->nullable();
            $table->string('DS_REPASSE')->nullable();
            $table->string('VL_PERCENTUAL_PAGO')->nullable();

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
        Schema::dropIfExists('repasses');
    }
}
