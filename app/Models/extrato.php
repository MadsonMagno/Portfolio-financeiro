<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PDO;
use Auth;

class Extrato extends Model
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
            //    $db_username = "pmfinanceiro";
            // $db_password = "financeiro478";

            $db_username = "SISTEMA_FINANCEIRO";
            $db_password = "vbW2u^hD!A3v";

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


    public static function getRepasse(){



        // $sql= "SELECT *  from VDIC_DAHER_REPASSE_PRESTADOR_3 WHERE DT_ATENDIMENTO >= TO_DATE('01/01/2019','DD/MM/YYYY')";
        //$sql= "SELECT *  from prestador where cd_prestador < 10";

        $sql = "

            SELECT

            (CD_ATENDIMENTO||','||CD_REG_FAT||','||CD_LANCAMENTO||','||CD_PRESTADOR) AS CHAVE,
            CD_REPASSE,
            CD_ATENDIMENTO,
            PACIENTE,
            UNID_INT,
            LEITO,
            CD_PRO_FAT,
            CD_LANCAMENTO,
            PROCEDIMENTO,
            DT_ATENDIMENTO,
            DT_LANCAMENTO,
            HR_LANCAMENTO,
            REPASSE,
            QT_LANCAMENTO,
            VL_FATURADO_INT,
            CD_REMESSA,
            CD_CONVENIO,
            CONVENIO,
            CD_PRESTADOR,
            PRESTADOR,
            CD_ATI_MED,
            DS_ATI_MED,
            CD_PRESTADOR_REPASSE,
            NM_PRESTADOR,
            CD_REG_FAT,
            ABERTURA,
            FECHAMENTO,
            COMPETENCIA,
            DATA_REPASSE,
            DS_REPASSE,
            CASE
                WHEN Nvl(VL_FATURADO_INT, 1) = 0 THEN NULL -- Retorna NULL se o divisor for zero
                ELSE ROUND(((Nvl(repasse, 1) * 100) / Nvl(VL_FATURADO_INT, 1)), 2)
            END AS VL_PERCENTUAL_PAGO


            FROM
            (

            SELECT
            IT_REPASSE.CD_REPASSE CD_REPASSE,
            REG_FAT.CD_ATENDIMENTO,
            PACIENTE.NM_PACIENTE PACIENTE,
            UNID_INT.DS_UNID_INT UNID_INT,
            LEITO.DS_RESUMO LEITO,
            ITREG_FAT.CD_PRO_FAT,
            ITREG_FAT.CD_LANCAMENTO,
            PRO_FAT.DS_PRO_FAT PROCEDIMENTO,
            TO_CHAR(ATENDIME.DT_ATENDIMENTO, 'DD/MM/YYYY') DT_ATENDIMENTO,
            TO_CHAR(ITREG_FAT.DT_LANCAMENTO, 'DD/MM/YYYY') DT_LANCAMENTO,
            TO_CHAR(ITREG_FAT.HR_LANCAMENTO, 'HH24:MI') HR_LANCAMENTO,
            SUM(IT_REPASSE.VL_REPASSE) REPASSE,
            SUM(ITREG_FAT.QT_LANCAMENTO) QT_LANCAMENTO,
            Max(RC.VL_TOTAL_CONTA)  VL_FATURADO_INT,
            REG_FAT.CD_REMESSA,
            REG_FAT.CD_CONVENIO,
            CONVENIO.NM_CONVENIO CONVENIO,
            IT_REPASSE.CD_PRESTADOR,
            PRESTADOR.NM_PRESTADOR PRESTADOR,
            ATI_MED.CD_ATI_MED,
            ATI_MED.DS_ATI_MED,
            IT_REPASSE.CD_PRESTADOR_REPASSE,
            PR.NM_PRESTADOR,
            REG_FAT.CD_REG_FAT CD_REG_FAT,
            TO_CHAR(REG_FAT.DT_INICIO, 'DD/MM/YYYY') ABERTURA,
            TO_CHAR(REG_FAT.DT_FINAL, 'DD/MM/YYYY') FECHAMENTO,
            TO_CHAR(REPASSE.DT_COMPETENCIA, 'MM/YYYY') COMPETENCIA,
            TO_CHAR(REPASSE.DT_REPASSE, 'DD/MM/YYYY') DATA_REPASSE,
            REPASSE.DS_REPASSE DS_REPASSE


            FROM
            REG_FAT,
            ITREG_FAT,
            IT_REPASSE,
            ATENDIME,
            PACIENTE,
            PRO_FAT PRO_FAT,
            CONVENIO,
            PRESTADOR,
            PRESTADOR PR,
            ATI_MED,
            LEITO,
            UNID_INT,
            REPASSE,
            REPASSE_CONSOLIDADO RC


            WHERE ITREG_FAT.CD_REG_FAT = REG_FAT.CD_REG_FAT(+)
            AND IT_REPASSE.CD_REG_FAT = ITREG_FAT.CD_REG_FAT(+)
            AND ITREG_FAT.CD_LANCAMENTO(+) = IT_REPASSE.CD_LANCAMENTO_FAT
            AND ATENDIME.CD_ATENDIMENTO(+) = REG_FAT.CD_ATENDIMENTO
            AND PACIENTE.CD_PACIENTE = ATENDIME.CD_PACIENTE
            AND PRO_FAT.CD_PRO_FAT = ITREG_FAT.CD_PRO_FAT
            AND CONVENIO.CD_CONVENIO(+) = REG_FAT.CD_CONVENIO
            AND PRESTADOR.CD_PRESTADOR = IT_REPASSE.CD_PRESTADOR
            AND PR.CD_PRESTADOR = IT_REPASSE.CD_PRESTADOR_REPASSE
            AND ATI_MED.CD_ATI_MED(+) = IT_REPASSE.CD_ATI_MED
            AND ATENDIME.CD_LEITO = LEITO.CD_LEITO(+)
            AND UNID_INT.CD_UNID_INT = LEITO.CD_UNID_INT
            AND REPASSE.CD_REPASSE = IT_REPASSE.CD_REPASSE
            AND IT_REPASSE.CD_IT_REPASSE = RC.CD_IT_REPASSE(+)


            GROUP BY

            IT_REPASSE.CD_REPASSE ,
            REG_FAT.CD_ATENDIMENTO,
            PACIENTE.NM_PACIENTE ,
            UNID_INT.DS_UNID_INT ,
            LEITO.DS_RESUMO ,
            ITREG_FAT.CD_PRO_FAT,
            ITREG_FAT.CD_LANCAMENTO,
            PRO_FAT.DS_PRO_FAT ,
            ATENDIME.DT_ATENDIMENTO,
            ITREG_FAT.DT_LANCAMENTO,
            ITREG_FAT.HR_LANCAMENTO,
            REG_FAT.CD_REMESSA,
            REG_FAT.CD_CONVENIO,
            CONVENIO.NM_CONVENIO ,
            IT_REPASSE.CD_PRESTADOR,
            PRESTADOR.NM_PRESTADOR ,
            ATI_MED.CD_ATI_MED,
            ATI_MED.DS_ATI_MED,
            IT_REPASSE.CD_PRESTADOR_REPASSE,
            PR.NM_PRESTADOR,
            REG_FAT.CD_REG_FAT ,
            REG_FAT.DT_INICIO ,
            REG_FAT.DT_FINAL ,
            REPASSE.DT_COMPETENCIA ,
            REPASSE.DT_REPASSE ,
            REPASSE.DS_REPASSE

            UNION ALL

            SELECT
            IT.CD_REPASSE CD_REPASSE,
            I.CD_ATENDIMENTO,
            P.NM_PACIENTE PACIENTE,
            U.DS_UNID_INT UNID_INT,
            L.DS_RESUMO LEITO,
            I.CD_PRO_FAT,
            I.CD_LANCAMENTO,
            (SELECT DS_PRO_FAT FROM PRO_FAT WHERE CD_PRO_FAT= I.CD_PRO_FAT) PROCEDIMENTO,
            To_Char(A.DT_ATENDIMENTO, 'DD/MM/YYYY') DT_ATENDIMENTO,
            TO_CHAR(I.HR_LANCAMENTO, 'DD/MM/YYYY') DT_LANCAMENTO,
            TO_CHAR(I.HR_LANCAMENTO, 'HH24:MI') HR_LANCAMENTO,
            SUM(IT.VL_REPASSE) REPASSE,
            SUM(I.QT_LANCAMENTO) QT_LANCAMENTO,
            SUM(I.VL_UNITARIO) VL_FATURADO_INT,
            R.CD_REMESSA,
            R.CD_CONVENIO,
            C.NM_CONVENIO CONVENIO,
            IT.CD_PRESTADOR,
            PR.NM_PRESTADOR PRESTADOR,
            M.CD_ATI_MED,
            M.DS_ATI_MED,
            IT.CD_PRESTADOR_REPASSE,
            (SELECT NM_PRESTADOR FROM PRESTADOR WHERE CD_PRESTADOR=IT.CD_PRESTADOR_REPASSE) NM_PRESTADOR,
            R.CD_REG_AMB CD_REG_FAT,
            TO_CHAR(I.HR_LANCAMENTO, 'DD/MM/YYYY') ABERTURA,
            TO_CHAR(I.DT_FECHAMENTO, 'DD/MM/YYYY') FECHAMENTO,
            TO_CHAR(RE.DT_COMPETENCIA, 'MM/YYYY') COMPETENCIA,
            TO_CHAR(RE.DT_REPASSE, 'DD/MM/YYYY') DATA_REPASSE,
            RE.DS_REPASSE DS_REPASSE
            FROM REG_AMB R
            INNER JOIN ITREG_AMB I ON R.CD_REG_AMB   = I.CD_REG_AMB
            LEFT JOIN IT_REPASSE IT ON IT.CD_REG_AMB = I.CD_REG_AMB AND IT.CD_LANCAMENTO_AMB = I.CD_LANCAMENTO
            INNER JOIN REPASSE RE ON RE.CD_REPASSE = IT.CD_REPASSE
            LEFT JOIN ATENDIME A ON A.CD_ATENDIMENTO = I.CD_ATENDIMENTO
            INNER JOIN PACIENTE P ON P.CD_PACIENTE   = A.CD_PACIENTE
            INNER JOIN CONVENIO C ON C.CD_CONVENIO   = R.CD_CONVENIO
            INNER JOIN PRESTADOR PR ON PR.CD_PRESTADOR = IT.CD_PRESTADOR
            LEFT OUTER JOIN ATI_MED M ON M.CD_ATI_MED = IT.CD_ATI_MED
            LEFT JOIN LEITO L ON L.CD_LEITO=A.CD_LEITO
            LEFT JOIN UNID_INT U ON U.CD_UNID_INT=L.CD_UNID_INT
            GROUP BY
            IT.CD_REPASSE,
            I.CD_ATENDIMENTO,
            P.NM_PACIENTE,
            U.DS_UNID_INT,
            L.DS_RESUMO,
            I.CD_PRO_FAT,
            I.CD_LANCAMENTO,
            A.DT_ATENDIMENTO,
            I.HR_LANCAMENTO,
            I.VL_UNITARIO,
            R.CD_REMESSA,
            R.CD_CONVENIO,
            C.NM_CONVENIO,
            IT.CD_PRESTADOR,
            PR.NM_PRESTADOR,
            M.CD_ATI_MED,
            M.DS_ATI_MED,
            IT.CD_PRESTADOR_REPASSE,
            R.CD_REG_AMB,
            I.DT_FECHAMENTO,
            TO_CHAR(RE.DT_COMPETENCIA, 'MM/YYYY'),
            TO_CHAR(RE.DT_REPASSE, 'DD/MM/YYYY'),
            RE.DS_REPASSE
            UNION ALL
            SELECT
            A.CD_REPASSE AS cd_repasse,
            0 AS cd_atendimento,
            '' AS paciente,
            '' AS unid_int,
            '' AS leito,
            '' AS cd_pro_fat,
            A.CD_REPASSE AS cd_lancamento,
            '' AS procedimento,
            To_Char(A.DT_REPASSE, 'DD/MM/YYYY') AS DT_ATENDIMENTO,
            TO_CHAR(A.DT_REPASSE, 'DD/MM/YYYY') DT_LANCAMENTO,
            TO_CHAR(A.DT_REPASSE, 'HH24:MI') HR_LANCAMENTO,
            B.VL_REPASSE AS repasse,
            1 AS qt_lancamento,
            B.VL_REPASSE AS vl_faturado_int,
            0 AS cd_remessa,
            0 AS cd_convenio,
            '' AS convenio,
            B.CD_PRESTADOR AS cd_prestador,
            C.NM_PRESTADOR AS prestador,
            '' AS cd_ati_med,
            '' AS ds_ati_med,
            B.CD_PRESTADOR_REPASSE AS cd_prestador_repasse,
            C.NM_PRESTADOR AS nm_prestador,
            0 AS cd_reg_fat,
            '' AS abertura,
            '' AS fechamento,
            TO_CHAR(A.DT_COMPETENCIA, 'MM/YYYY') AS competencia,
            TO_CHAR(A.DT_REPASSE, 'DD/MM/YYYY') AS data_repasse,
            A.DS_REPASSE AS ds_repasse
            FROM
            REPASSE A,
            REPASSE_PRESTADOR B,
            PRESTADOR C
            WHERE A.CD_REPASSE = B.CD_REPASSE
            AND B.CD_PRESTADOR = C.CD_PRESTADOR
            AND A.TP_REPASSE = 'M'

            )
            ORDER BY CD_REPASSE, CD_PRO_FAT, CD_PRESTADOR
        ";


        $retorno = Extrato::conexao($sql);



        Return $retorno;
    }


}
