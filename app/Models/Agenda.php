<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use PDO;

class Agenda extends Model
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
        $db_username = "dbadw";
        $db_password = "dbadw";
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

        $PRESTADOR = Auth::user()->cd_prestador;

        $sql= "SELECT aviso_cirurgia.cd_atendimento par_cd_atendimento,
        aviso_cirurgia.cd_paciente       par_cd_paciente,
        Decode( aviso_cirurgia.cd_atendimento, NULL, 'S', 'N')  par_sn_pendente,
        NULL                             par_status,
        to_char(age_cir.dt_inicio_age_cir, 'YYYY-MM-DD HH24:MI:SS')        par_hora_inicio,
        to_char(age_cir.dt_final_age_cir, 'YYYY-MM-DD HH24:MI:SS')         par_hora_fim,
        sal_cir.ds_sal_cir               par_nm_agenda,
        age_cir.dt_inicio_age_cir par_dt_agenda,
        age_cir.dt_final_age_cir par_dt_agenda_fim,
        Nvl(paciente.nm_paciente, aviso_cirurgia.nm_paciente)  par_nm_titulo,
        'Cirurgi?o: ' || (SELECT nm_prestador FROM dbamv.prestador_aviso WHERE cd_aviso_cirurgia = aviso_cirurgia.cd_aviso_cirurgia AND sn_principal = 'S' AND ROWNUM = 1)  Ext_01_Cirurgiao,
        'Cirurgia(s):'
            || Chr(10) || '   ' || Dbamv.fnc_mvpep_ret_desc_cirurgia(aviso_cirurgia.cd_aviso_cirurgia) AS Ext_02_Cirurgia,
        'aviso: ' || aviso_cirurgia.cd_aviso_cirurgia  Ext_03_aviso_cirurgia
        FROM dbamv.age_cir
            ,dbamv.sal_cir
            ,dbamv.aviso_cirurgia
            ,dbamv.equipe_medica
            ,dbamv.paciente
            ,dbamv.prestador_aviso
         WHERE prestador_aviso.cd_prestador = $PRESTADOR
           AND prestador_aviso.cd_aviso_cirurgia = aviso_cirurgia.cd_aviso_cirurgia
           AND sal_cir.cd_sal_cir = age_cir.cd_sal_cir
           AND aviso_cirurgia.cd_aviso_cirurgia = age_cir.cd_aviso_cirurgia
           AND equipe_medica.cd_equipe_medica (+)= age_cir.cd_equipe_medica
           AND paciente.cd_paciente (+)= aviso_cirurgia.cd_paciente
       GROUP BY aviso_cirurgia.cd_atendimento
               ,aviso_cirurgia.cd_paciente
               ,Decode( aviso_cirurgia.cd_atendimento, NULL, 'S', Decode( age_cir.sn_impresso, 'S', 'N', 'S' ))
               ,age_cir.dt_inicio_age_cir
               ,age_cir.dt_final_age_cir
               ,sal_cir.ds_sal_cir
               ,Trunc(age_cir.dt_inicio_age_cir)
               ,Nvl(paciente.nm_paciente,aviso_cirurgia.nm_paciente)
               ,aviso_cirurgia.cd_aviso_cirurgia
      ";

        $retorno = Agenda::conexao($sql);



        Return $retorno;
    }


    public static function getByPrestador($cd_prestador){

        $PRESTADOR = $cd_prestador;

        $sql= "SELECT aviso_cirurgia.cd_atendimento par_cd_atendimento,
        aviso_cirurgia.cd_paciente       par_cd_paciente,
        Decode( aviso_cirurgia.cd_atendimento, NULL, 'S', 'N')  par_sn_pendente,
        NULL                             par_status,
        to_char(age_cir.dt_inicio_age_cir, 'YYYY-MM-DD HH24:MI:SS')        par_hora_inicio,
        to_char(age_cir.dt_final_age_cir, 'YYYY-MM-DD HH24:MI:SS')         par_hora_fim,
        sal_cir.ds_sal_cir               par_nm_agenda,
        age_cir.dt_inicio_age_cir par_dt_agenda,
        age_cir.dt_final_age_cir par_dt_agenda_fim,
        Nvl(paciente.nm_paciente, aviso_cirurgia.nm_paciente)  par_nm_titulo,
        'Cirurgi?o: ' || (SELECT nm_prestador FROM dbamv.prestador_aviso WHERE cd_aviso_cirurgia = aviso_cirurgia.cd_aviso_cirurgia AND sn_principal = 'S' AND ROWNUM = 1)  Ext_01_Cirurgiao,
        'Cirurgia(s):'
            || Chr(10) || '   ' || Dbamv.fnc_mvpep_ret_desc_cirurgia(aviso_cirurgia.cd_aviso_cirurgia) AS Ext_02_Cirurgia,
        'aviso: ' || aviso_cirurgia.cd_aviso_cirurgia  Ext_03_aviso_cirurgia
        FROM dbamv.age_cir
            ,dbamv.sal_cir
            ,dbamv.aviso_cirurgia
            ,dbamv.equipe_medica
            ,dbamv.paciente
            ,dbamv.prestador_aviso
         WHERE prestador_aviso.cd_prestador = $PRESTADOR
           AND prestador_aviso.cd_aviso_cirurgia = aviso_cirurgia.cd_aviso_cirurgia
           AND sal_cir.cd_sal_cir = age_cir.cd_sal_cir
           AND aviso_cirurgia.cd_aviso_cirurgia = age_cir.cd_aviso_cirurgia
           AND equipe_medica.cd_equipe_medica (+)= age_cir.cd_equipe_medica
           AND paciente.cd_paciente (+)= aviso_cirurgia.cd_paciente
       GROUP BY aviso_cirurgia.cd_atendimento
               ,aviso_cirurgia.cd_paciente
               ,Decode( aviso_cirurgia.cd_atendimento, NULL, 'S', Decode( age_cir.sn_impresso, 'S', 'N', 'S' ))
               ,age_cir.dt_inicio_age_cir
               ,age_cir.dt_final_age_cir
               ,sal_cir.ds_sal_cir
               ,Trunc(age_cir.dt_inicio_age_cir)
               ,Nvl(paciente.nm_paciente,aviso_cirurgia.nm_paciente)
               ,aviso_cirurgia.cd_aviso_cirurgia
      ";

        $retorno = Agenda::conexao($sql);



        Return $retorno;
    }

    public static function getUsers(){



        $sql= "SELECT *  from dbasgu.usuarios where cd_usuario = 'JOHN.ARAUJO'";

        $retorno = Agenda::conexao($sql);



        Return $retorno;
    }
}
