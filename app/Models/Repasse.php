<?php

namespace App\Models;

use DateTime;
use DB;
use Illuminate\Database\Eloquent\Model;
use Log;
use PDO;

class Repasse extends Model
{
    //


    protected $guarded = ['id'];
    protected $appends = ['status','pago','label','data_pagamento'];
    protected $table = 'repasses';

    public function getStatusAttribute()
    {

        $status = Historico::where('chave',  $this->attributes['chave'])->orderby('id', 'desc')->get();

        if (count($status)) {
            return $this->abrev($status[0]['status']);
        }else{
            return 'NG';
        };


    }

    public function getDataPagamentoAttribute()
    {

        $status = Historico::where('chave',  $this->attributes['chave'])->orderby('id', 'desc')->get();

        if (count($status)) {
            return $status[0]['data_pagamento'];
        }else{
            return '-';
        };


    }

    public function getDtAtendimentoAttribute(){

        return  date('d/m/Y',  strtotime($this->attributes['DT_ATENDIMENTO']));

    }

    public function getDataRepasseAttribute(){

        return  date('d/m/Y',  strtotime($this->attributes['DATA_REPASSE']));

    }

    public function getDataAttribute()
    {

        // $data  = strtotime($this->attributes['DT_ATENDIMENTO']) ;
        $data  = DateTime::createFromFormat('d/m/y', $this->attributes['DT_ATENDIMENTO']);

        return $data;
    }

    public function getPagoAttribute()
    {

        $status = Historico::where('chave',  $this->attributes['chave'])->orderby('id', 'desc')->get();

        if (count($status)) {
             if($status[0]['valor_pago'] > 0){
                 return  $status[0]['valor_pago']  ;
             }

            //return $status[0]['valor_pago'];
        }else{
            return '0';
        };

        return '0';

    }

    public function getLabelAttribute()
    {

        $status = Historico::where('chave',  $this->attributes['chave'])->orderby('id', 'desc')->get();

        if (count($status)) {
            $label = $this->getLabel( $status[0]['status']);
            return $label;
        }else{
            return 'default';
        };


    }

    public function getProcedimentoAttribute(){

        return  str_replace(',',' ', $this->attributes['PROCEDIMENTO']) ;
    }

    // public function getRepasseAttribute(){

    //     return  number_format($this->attributes['REPASSE'],2,',','.');
    // }


    public function getLabel($status){


        switch ($status) {
            case 'Aguardando':
                return 'success';
                break;
            case 'Pendente':
                return 'danger';
                break;
            case 'Comprometido':
                return 'warning';
                break;
            case 'Quitado':
                return 'info';
                break;

            default:
                return 'default';
                break;
        }



    }

    public function abrev($status){


        switch ($status) {
            case 'Aguardando':
                return 'AG';
                break;
            case 'Pendente':
                return 'PE';
                break;
            case 'Comprometido':
                return 'CO';
                break;
            case 'Quitado':
                return 'QT';
                break;

            default:
                return 'default';
                break;
        }



    }

    public static function getRepasses($cd_prestador, $data_ini, $data_fim){

        return $this->where('CD_PRESTADOR', $cd_prestador)->whereBetween('DT_ATENDIMENTO',[$data_ini, $data_fim])->orderBy('DT_ATENDIMENTO', 'ASC')->get();

    }

}
