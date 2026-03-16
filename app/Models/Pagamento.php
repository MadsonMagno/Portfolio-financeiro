<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\MedicoScope;
use Auth;
use PDO;

class Pagamento extends Model
{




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

                $row =$stmt->fetchAll(PDO::FETCH_ASSOC);

                $lista = $row;

            }else{
                $lista = null;
            }

            Return $lista;


    }


    public static function getAll(){

        $data_ini = date('01.m.Y');


        $sql= "SELECT *  from VDIC_DAHER_REPASSE_PRESTADOR_3 where DT_ATENDIMENTO >= TO_DATE('$data_ini','DD.MM.YYYY')";

        $retorno = Pagamento::conexao($sql);


        Return $retorno;
    }

    public static function getbyid($id){


        $chave = explode(",",$id);

        $sql= "SELECT *  from VDIC_DAHER_REPASSE_PRESTADOR_3 where CD_ATENDIMENTO = $chave[0] and CD_REG_FAT = $chave[1] and CD_LANCAMENTO = $chave[2] AND CD_PRESTADOR = $chave[3]";

        $retorno = Pagamento::conexao($sql);


        Return $retorno;
    }


    public static function getWhere($dados){

        $data_ini = date('d.m.Y', strtotime($dados['data_ini']));
        $data_fim = date('d.m.Y', strtotime($dados['data_fim']));

         $sql= "SELECT *  from VDIC_DAHER_REPASSE_PRESTADOR_3 where $dados[data] BETWEEN TO_DATE('$data_ini','DD.MM.YYYY') and TO_DATE('$data_fim','DD.MM.YYYY')";

        $retorno = Pagamento::conexao($sql);



        Return $retorno;
    }


    public static function getPrestador(){



        $sql= "SELECT CD_PRESTADOR, CONVERT( NM_PRESTADOR, 'utf8', 'us7ascii' ) AS NM_PRESTADOR, CONVERT( DS_EMAIL, 'utf8', 'us7ascii' ) AS DS_EMAIL  FROM prestador   ORDER BY CD_PRESTADOR";

        $retorno = Pagamento::conexao($sql);


        Return $retorno;
    }




}
