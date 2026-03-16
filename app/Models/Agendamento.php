<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\Extrato;

class Agendamento extends Model
{
    //
    public static function conexao($sql) {



        $tns = "
        (DESCRIPTION =
            (ADDRESS_LIST =
              (ADDRESS = (PROTOCOL = TCP)(HOST = oda-scan.hdls.home)(PORT = 1521))
            )
            (CONNECT_DATA =
              (SERVICE_NAME = MVHTML5)
            )
          )
               ";
        $db_username = "pmfinanceiro";
        $db_password = "financeiro478";
        try{
            $conn = new PDO("oci:dbname=".$tns,$db_username,$db_password);

        }catch(PDOException $e){
            echo ($e->getMessage());
        }


            $stmt = $conn->query($sql);

            if($stmt){

                $row =$stmt->fetchAll();

                $lista = $row;

            }else{
                $lista = null;
            }

            Return $lista;


    }

    public static function getAll(){

        $PRESTADOR = Auth::user()->cd_prestador;

        $sql= "SELECT *  from VDIC_DH_WORKFLOW_TOT_PRESTADOR WHERE CD_PRESTADOR = $PRESTADOR";

        $retorno = Extrato::conexao($sql);



        Return $retorno;
    }


    public static function getLista(){

        $PRESTADOR = Auth::user()->cd_prestador;

        $sql= "SELECT *  from VDIC_DH_WORKFLOW_LISTA_PREST WHERE CD_PRESTADOR = $PRESTADOR";

        $retorno = Extrato::conexao($sql);



        Return $retorno;
    }

    public static function getHistorico($aviso){



        $sql= "SELECT *  from registro_contato WHERE CD_REGISTRO_VINCULADO = $aviso ORDER BY DT_CONTATO DESC";

        $retorno = Extrato::conexao($sql);



        Return $retorno;
    }

}
