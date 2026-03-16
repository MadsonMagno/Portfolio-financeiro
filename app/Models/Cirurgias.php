<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PDO;

class Cirurgias extends Model
{
    //
    protected $guarded = ['id'];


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

    public static function getParecer($especialidade){

        $sql = "select CODIGO_ACAO, CD_PARECER_MEDICO, CODIGO_DO_ATENDIMENTO, TIPO_ATENDIMENTO, DATA_SOLICITACAO, NOME_DO_PACIENTE, CD_PACIENTE, NOME_DO_SETOR, NOME_DO_LEITO, NOME_DO_PRESTADOR_SOLICITANTE, NOME_DO_PRESTADOR_RESPOSTA, ESPECIALIDADE_REQUISITADA,  STATUS_SITUACAO from vdic_lista_parecer_medico where STATUS_SITUACAO = 'Solicitado' and ESPECIALIDADE_REQUISITADA = '$especialidade' AND DATA_SOLICITACAO >= SYSDATE-16";

        $retorno = Cirurgias::conexao($sql);

        Return $retorno;

    }

    public static function getCirurgias_bkp($data){

        // $sql= "
        // SELECT

        // AA.CD_ATENDIMENTO
        // ,AD.CD_PRO_FAT
        // ,AD.DS_CIRURGIA
        // ,AF.NM_CONVENIO
        // ,AB.NM_PACIENTE
        // ,Dbamv.Fnc_Fscc_Outras_Cirurgias_Av(AB.CD_AVISO_CIRURGIA) OUTRAS_CIRURGIAS
        // ,AI.NM_PRESTADOR
        // ,AI.CD_PRESTADOR
        // ,AJ.DS_ATI_MED
        // ,AB.DT_REALIZACAO
        // ,AD.TP_CIRURGIA
        // ,AB.TP_CIRURGIAS

        // FROM

        // ATENDIME          AA
        // ,AVISO_CIRURGIA   AB
        // ,CIRURGIA_AVISO   AC
        // ,CIRURGIA         AD
        // ,REG_FAT          AE
        // ,CONVENIO         AF
        // ,PRESTADOR_AVISO  AH
        // ,PRESTADOR        AI
        // ,ATI_MED          AJ

        // WHERE AA.CD_ATENDIMENTO     = AB.CD_ATENDIMENTO
        // AND AB.CD_AVISO_CIRURGIA    = AC.CD_AVISO_CIRURGIA
        // AND AD.CD_CIRURGIA          = AC.CD_CIRURGIA
        // AND AA.CD_ATENDIMENTO       = AE.CD_ATENDIMENTO
        // AND AC.CD_CONVENIO          = AF.CD_CONVENIO

        // AND AB.CD_AVISO_CIRURGIA    = AH.CD_AVISO_CIRURGIA
        // AND AC.CD_CIRURGIA_AVISO    = AH.CD_CIRURGIA_AVISO
        // AND AH.CD_PRESTADOR         = AI.CD_PRESTADOR
        // AND AH.CD_ATI_MED           = AJ.CD_ATI_MED

        // AND AA.CD_MULTI_EMPRESA     = 1
        // AND AB.TP_SITUACAO          = 'R'
        // AND AC.SN_PRINCIPAL         = 'S'
        // AND AJ.TP_FUNCAO            in ( 'C', 'A' )


        // AND to_char(AB.DT_REALIZACAO,'YYYY-MM-DD') = '$data'

        // GROUP BY

        // AA.CD_ATENDIMENTO
        // ,AD.CD_PRO_FAT
        // ,AD.DS_CIRURGIA
        // ,AF.NM_CONVENIO
        // ,AB.NM_PACIENTE
        // ,Dbamv.Fnc_Fscc_Outras_Cirurgias_Av(AB.CD_AVISO_CIRURGIA)
        // ,AI.NM_PRESTADOR
        // ,AI.CD_PRESTADOR
        // ,AJ.DS_ATI_MED
        // ,AB.DT_REALIZACAO
        // ,AD.TP_CIRURGIA
        // ,AB.TP_CIRURGIAS


        // ORDER BY

        // AA.CD_ATENDIMENTO



        // ";


        $sql = "

        SELECT

ITF.CD_LANCAMENTO,
RFT.CD_ATENDIMENTO,
ITF.CD_PRO_FAT,
PFT.DS_PRO_FAT,
CON.NM_CONVENIO,
PCT.NM_PACIENTE,
PST.NM_PRESTADOR,
PST.CD_PRESTADOR,
ILM.CD_ATI_MED,
ITF.DT_LANCAMENTO,
(RFT.CD_ATENDIMENTO||','||ITF.CD_REG_FAT||','||ITF.CD_LANCAMENTO||','||PST.CD_PRESTADOR) AS CHAVE


FROM ITREG_FAT  ITF

INNER JOIN REG_FAT RFT  ON ITF.CD_REG_FAT  = RFT.CD_REG_FAT
INNER JOIN PRO_FAT PFT  ON ITF.CD_PRO_FAT  = PFT.CD_PRO_FAT
INNER JOIN CONVENIO CON ON RFT.CD_CONVENIO = CON.CD_CONVENIO
INNER JOIN ATENDIME ATE ON RFT.CD_ATENDIMENTO = ATE.CD_ATENDIMENTO
INNER JOIN PACIENTE PCT ON ATE.CD_PACIENTE = PCT.CD_PACIENTE


LEFT JOIN AVISO_CIRURGIA   AVC         ON ITF.CD_MVTO        = AVC.CD_AVISO_CIRURGIA
INNER JOIN ITLAN_MED        ILM         ON (ILM.CD_REG_FAT     = ITF.CD_REG_FAT AND ILM.CD_LANCAMENTO = ITF.CD_LANCAMENTO )

INNER JOIN PRESTADOR PST ON ILM.CD_PRESTADOR = PST.CD_PRESTADOR


WHERE

ITF.TP_MVTO IN ('Cirurgia', 'Faturamento')

AND to_char(ITF.DT_LANCAMENTO,'YYYY-MM-DD') = '$data'

--AND ITF.CD_REG_FAT = 39927





        ";

        $retorno = Cirurgias::conexao($sql);

        Return $retorno;
    }

    public static function getCirurgias($data){


        /* $sql = "

        SELECT

            CD_AVISO_CIRURGIA
            , CD_PRESTADOR
            , NM_PRESTADOR
            , CD_PRO_FAT
            , DS_CIRURGIA
            , DT_REALIZACAO
            , HR_REALIZACAO
            , NM_PACIENTE
            , CD_ATENDIMENTO
            , NM_CONVENIO
            , DS_ATI_MED
            , CONTA
            , LANC_CIR
            , LANC_FAT
            , ORIGEM
            , NVL(LANC_CIR,LANC_FAT) AS LANCAMENTO
            , (CD_ATENDIMENTO||','||CONTA||','||NVL(LANC_CIR,LANC_FAT)||','||CD_PRESTADOR ) AS CHAVE


            FROM (


                    SELECT

                    Q1.CD_AVISO_CIRURGIA
                    , Q1.CD_PRESTADOR
                    , NM_PRESTADOR
                    , Q1.CD_PRO_FAT
                    , Q1.DS_CIRURGIA
                    , Q1.DT_REALIZACAO
                    , Q1.HR_REALIZACAO
                    , Q1.NM_PACIENTE
                    , Q1.CD_ATENDIMENTO
                    , Q1.NM_CONVENIO
                    , Q1.DS_ATI_MED
                    , Q1.CONTA
                    --, (SELECT RF.CD_LANCAMENTO FROM ITREG_FAT RF WHERE RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.CD_MVTO = Q1.CD_AVISO_CIRURGIA ) AS LANC_CIR
                    , (SELECT RF.CD_LANCAMENTO FROM ITREG_FAT RF, ITLAN_MED ITLM WHERE (RF.CD_LANCAMENTO = ITLM.CD_LANCAMENTO AND RF.CD_REG_FAT = ITLM.CD_REG_FAT) AND RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.CD_MVTO = Q1.CD_AVISO_CIRURGIA AND ITLM.CD_PRESTADOR =  Q1.CD_PRESTADOR) AS LANC_CIR
                    , (SELECT MIN(RF.CD_LANCAMENTO) FROM ITREG_FAT RF WHERE RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.TP_MVTO = 'Faturamento' ) AS LANC_FAT
                    , 'CIRURGIA' AS ORIGEM



                    FROM (
                    SELECT
                    AVISO_CIRURGIA.CD_AVISO_CIRURGIA CD_AVISO_CIRURGIA
                    ,PRESTADOR.CD_PRESTADOR CD_PRESTADOR
                    ,NVL(PRESTADOR.NM_PRESTADOR,'NAO INFORMADO') NM_PRESTADOR
                    ,CIRURGIA.CD_PRO_FAT
                    ,CIRURGIA.DS_CIRURGIA DS_CIRURGIA
                    ,TRUNC(AVISO_CIRURGIA.DT_REALIZACAO) DT_REALIZACAO
                    , AVISO_CIRURGIA.DT_REALIZACAO HR_REALIZACAO
                    ,AVISO_CIRURGIA.NM_PACIENTE NM_PACIENTE
                    ,AVISO_CIRURGIA.CD_ATENDIMENTO CD_ATENDIMENTO
                    ,CONVENIO.NM_CONVENIO NM_CONVENIO
                    ,NVL(ATI_MED.DS_ATI_MED,'NAO INFORMADO') DS_ATI_MED
                    --,(SELECT ITRF.CD_REG_FAT FROM ITREG_FAT ITRF INNER JOIN REG_FAT RF ON ITRF.CD_REG_FAT = ITRF.CD_REG_FAT WHERE RF.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND ITRF.CD_PRO_FAT = CIRURGIA.CD_PRO_FAT ) AS CONTA
                    ,(SELECT RF.CD_REG_FAT FROM REG_FAT RF WHERE RF.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND RF.CD_CONVENIO = CONVENIO.CD_CONVENIO AND (AVISO_CIRURGIA.DT_REALIZACAO >= RF.DT_INICIO AND AVISO_CIRURGIA.DT_REALIZACAO <= RF.DT_FINAL) ) AS CONTA
                    FROM (
                    SELECT P_A.CD_PRESTADOR,
                    A_M.CD_ATI_MED,
                    A_M.DS_ATI_MED,
                    P_A.CD_CIRURGIA_AVISO,
                    P_A.CD_AVISO_CIRURGIA,
                    P_A.CD_CIRURGIA
                    FROM DBAMV.PRESTADOR_AVISO P_A,
                    DBAMV.ATI_MED A_M
                    WHERE A_M.CD_ATI_MED = P_A.CD_ATI_MED

                    ORDER BY A_M.NR_ORDEM_APRESENTACAO) PRESTADOR_AVISO -->PDA 101978
                    ,DBAMV.ATI_MED ATI_MED
                    ,DBAMV.PRESTADOR PRESTADOR
                    ,DBAMV.AVISO_CIRURGIA AVISO_CIRURGIA
                    ,DBAMV.CIRURGIA_AVISO CIRURGIA_AVISO
                    ,DBAMV.CIRURGIA CIRURGIA
                    ,DBAMV.CEN_CIR CEN_CIR
                    ,DBAMV.CONVENIO CONVENIO
                    ,Dbamv.Empresa_Convenio
                    Where Empresa_Convenio.Cd_Convenio = Convenio.Cd_Convenio
                    And Empresa_Convenio.Cd_Multi_Empresa = 1
                    And PRESTADOR_AVISO.CD_PRESTADOR = PRESTADOR.CD_PRESTADOR(+)
                    AND PRESTADOR_AVISO.CD_ATI_MED = ATI_MED.CD_ATI_MED(+)
                    AND AVISO_CIRURGIA.TP_SITUACAO = 'R'
                    AND AVISO_CIRURGIA.CD_CEN_CIR = CEN_CIR.CD_CEN_CIR
                    AND AVISO_CIRURGIA.CD_AVISO_CIRURGIA = CIRURGIA_AVISO.CD_AVISO_CIRURGIA
                    AND CIRURGIA_AVISO.CD_CIRURGIA_AVISO = PRESTADOR_AVISO.CD_CIRURGIA_AVISO(+)
                    AND CIRURGIA_AVISO.CD_CIRURGIA = CIRURGIA.CD_CIRURGIA
                    AND to_char(AVISO_CIRURGIA.DT_REALIZACAO,'YYYY-MM-DD') = '$data'
                    AND CIRURGIA_AVISO.CD_CONVENIO = CONVENIO.CD_CONVENIO(+)
                    AND AVISO_CIRURGIA.CD_MULTI_EMPRESA = 1
                    AND ATI_MED.CD_ATI_MED <> 06

                    ORDER BY AVISO_CIRURGIA.CD_AVISO_CIRURGIA
                    ,ATI_MED.NR_ORDEM_APRESENTACAO -->PDA 101978


                    )  Q1


                    UNION ALL

                    SELECT
                    ITRF.CD_MVTO AS CD_AVISO_CIRURGIA
                    ,PRES.CD_PRESTADOR AS CD_PRESTADOR
                    ,PRES.NM_PRESTADOR AS NM_PRESTADOR
                    ,ITRF.CD_PRO_FAT AS CD_PRO_FAT
                    ,PRFT.DS_PRO_FAT AS DS_CIRURGIA
                    ,ITRF.DT_LANCAMENTO AS DT_REALIZACAO
                    ,ITRF.HR_LANCAMENTO AS HR_REALIZACAO
                    ,PACT.NM_PACIENTE AS NM_PACIENTE
                    ,ATEN.CD_ATENDIMENTO AS CD_ATENDIMENTO
                    ,CONV.NM_CONVENIO AS NM_CONVENIO
                    ,ATIM.DS_ATI_MED AS DS_ATI_MED
                    ,ITRF.CD_REG_FAT AS CONTA
                    ,NULL AS LANC_CIR
                    ,ITRF.CD_LANCAMENTO AS LANC_FAT
                    , 'FATURAMENTO' AS ORIGEM

                    FROM ITREG_FAT  ITRF

                    INNER JOIN REG_FAT  RFAT ON ITRF.CD_REG_FAT = RFAT.CD_REG_FAT
                    LEFT JOIN ITLAN_MED ITLM ON (ITLM.CD_REG_FAT = ITRF.CD_REG_FAT AND ITLM.CD_LANCAMENTO = ITRF.CD_LANCAMENTO)
                    LEFT JOIN PRESTADOR PRES ON Nvl(ITLM.CD_PRESTADOR, ITRF.CD_PRESTADOR)  = PRES.CD_PRESTADOR
                    LEFT JOIN ATI_MED ATIM ON Nvl(ITLM.CD_ATI_MED,ITRF.CD_ATI_MED)  = ATIM.CD_ATI_MED
                    INNER JOIN PRO_FAT PRFT ON ITRF.CD_PRO_FAT = PRFT.CD_PRO_FAT
                    INNER JOIN ATENDIME ATEN ON ATEN.CD_ATENDIMENTO = RFAT.CD_ATENDIMENTO
                    INNER JOIN PACIENTE PACT ON PACT.CD_PACIENTE = ATEN.CD_PACIENTE
                    INNER JOIN CONVENIO CONV ON RFAT.CD_CONVENIO = CONV.CD_CONVENIO

                    WHERE to_char(ITRF.DT_LANCAMENTO,'YYYY-MM-DD') = '$data'
                    AND ((ITRF.TP_MVTO = 'Faturamento' AND ITLM.CD_PRESTADOR IS NOT NULL)  OR (ITRF.CD_SETOR = 3 AND ITRF.CD_PRESTADOR IS NOT NULL AND ITRF.CD_PRO_FAT <> 40811026 ))
                    --AND ITRF.CD_MVTO IS NOT NULL

            )



        "; */


        $sql = "


        SELECT

            R.CD_AVISO_CIRURGIA
            , R.CD_PRESTADOR
            , R.NM_PRESTADOR
            , R.CD_PRO_FAT
            , R.DS_CIRURGIA
            , R.DT_REALIZACAO
            , R.HR_REALIZACAO
            , R.NM_PACIENTE
            , R.CD_ATENDIMENTO
            , R.NM_CONVENIO
            , R.DS_ATI_MED
            , R.CONTA
            , R.LANC_CIR
            , R.LANC_FAT
            , R.ORIGEM
            , NVL(R.LANC_CIR,R.LANC_FAT) AS LANCAMENTO
            , (R.CD_ATENDIMENTO||','||R.CONTA||','||NVL(R.LANC_CIR,R.LANC_FAT)||','||R.CD_PRESTADOR ) AS CHAVE


            FROM (

                SELECT

                Q1.CD_AVISO_CIRURGIA
                , Q1.CD_PRESTADOR
                , NM_PRESTADOR
                , Q1.CD_PRO_FAT
                , Q1.DS_CIRURGIA
                , Q1.DT_REALIZACAO
                , Q1.HR_REALIZACAO
                , Q1.NM_PACIENTE
                , Q1.CD_ATENDIMENTO
                , Q1.NM_CONVENIO
                , Q1.DS_ATI_MED
                , Q1.CONTA
                --, (SELECT RF.CD_LANCAMENTO FROM ITREG_FAT RF WHERE RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.CD_MVTO = Q1.CD_AVISO_CIRURGIA ) AS LANC_CIR
                , (SELECT MAX(RF.CD_LANCAMENTO) FROM ITREG_FAT RF, ITLAN_MED ITLM WHERE (RF.CD_LANCAMENTO = ITLM.CD_LANCAMENTO AND RF.CD_REG_FAT = ITLM.CD_REG_FAT) AND RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.CD_MVTO = Q1.CD_AVISO_CIRURGIA AND ITLM.CD_PRESTADOR =  Q1.CD_PRESTADOR) AS LANC_CIR
                , (SELECT MIN(RF.CD_LANCAMENTO) FROM ITREG_FAT RF WHERE RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.TP_MVTO = 'Faturamento' ) AS LANC_FAT
                , 'CIRURGIA' AS ORIGEM




                FROM (
                    SELECT
                    AVISO_CIRURGIA.CD_AVISO_CIRURGIA CD_AVISO_CIRURGIA
                    ,PRESTADOR.CD_PRESTADOR CD_PRESTADOR
                    ,NVL(PRESTADOR.NM_PRESTADOR,'NAO INFORMADO') NM_PRESTADOR
                    ,CIRURGIA.CD_PRO_FAT
                    ,CIRURGIA.DS_CIRURGIA DS_CIRURGIA
                    ,TRUNC(AVISO_CIRURGIA.DT_REALIZACAO) DT_REALIZACAO
                    , AVISO_CIRURGIA.DT_REALIZACAO HR_REALIZACAO
                    ,AVISO_CIRURGIA.NM_PACIENTE NM_PACIENTE
                    ,AVISO_CIRURGIA.CD_ATENDIMENTO CD_ATENDIMENTO
                    ,CONVENIO.NM_CONVENIO NM_CONVENIO
                    ,NVL(ATI_MED.DS_ATI_MED,'NAO INFORMADO') DS_ATI_MED
                    --,(SELECT ITRF.CD_REG_FAT FROM ITREG_FAT ITRF INNER JOIN REG_FAT RF ON ITRF.CD_REG_FAT = ITRF.CD_REG_FAT WHERE RF.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND ITRF.CD_PRO_FAT = CIRURGIA.CD_PRO_FAT ) AS CONTA
                    ,(SELECT MAX(RF.CD_REG_FAT) FROM REG_FAT RF WHERE RF.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND RF.CD_CONVENIO = CONVENIO.CD_CONVENIO AND (AVISO_CIRURGIA.DT_REALIZACAO >= RF.DT_INICIO AND AVISO_CIRURGIA.DT_REALIZACAO <= RF.DT_FINAL) ) AS CONTA
                    FROM

                    (SELECT P_A.CD_PRESTADOR,
                    A_M.CD_ATI_MED,
                    A_M.DS_ATI_MED,
                    P_A.CD_CIRURGIA_AVISO,
                    P_A.CD_AVISO_CIRURGIA,
                    P_A.CD_CIRURGIA
                    FROM DBAMV.PRESTADOR_AVISO P_A,
                    DBAMV.ATI_MED A_M
                    WHERE A_M.CD_ATI_MED = P_A.CD_ATI_MED

                    ORDER BY A_M.NR_ORDEM_APRESENTACAO
                    ) PRESTADOR_AVISO -->PDA 101978
                    ,DBAMV.ATI_MED ATI_MED
                    ,DBAMV.PRESTADOR PRESTADOR
                    ,DBAMV.AVISO_CIRURGIA AVISO_CIRURGIA
                    ,DBAMV.CIRURGIA_AVISO CIRURGIA_AVISO
                    ,DBAMV.CIRURGIA CIRURGIA
                    ,DBAMV.CEN_CIR CEN_CIR
                    ,DBAMV.CONVENIO CONVENIO
                    ,Dbamv.Empresa_Convenio
                    Where Empresa_Convenio.Cd_Convenio = Convenio.Cd_Convenio
                    And Empresa_Convenio.Cd_Multi_Empresa = 1
                    And PRESTADOR_AVISO.CD_PRESTADOR = PRESTADOR.CD_PRESTADOR(+)
                    AND PRESTADOR_AVISO.CD_ATI_MED = ATI_MED.CD_ATI_MED(+)
                    AND AVISO_CIRURGIA.TP_SITUACAO = 'R'
                    AND AVISO_CIRURGIA.CD_CEN_CIR = CEN_CIR.CD_CEN_CIR
                    AND AVISO_CIRURGIA.CD_AVISO_CIRURGIA = CIRURGIA_AVISO.CD_AVISO_CIRURGIA
                    AND CIRURGIA_AVISO.CD_CIRURGIA_AVISO = PRESTADOR_AVISO.CD_CIRURGIA_AVISO(+)
                    AND CIRURGIA_AVISO.CD_CIRURGIA = CIRURGIA.CD_CIRURGIA
                    AND to_char(AVISO_CIRURGIA.DT_REALIZACAO,'YYYY-MM-DD') = '$data'
                    AND CIRURGIA_AVISO.CD_CONVENIO = CONVENIO.CD_CONVENIO(+)
                    AND AVISO_CIRURGIA.CD_MULTI_EMPRESA = 1
                    AND ATI_MED.CD_ATI_MED <> 06


                    ORDER BY AVISO_CIRURGIA.CD_AVISO_CIRURGIA
                        ,ATI_MED.NR_ORDEM_APRESENTACAO -->PDA 101978


                )  Q1


                UNION ALL

                SELECT
                ITRF.CD_MVTO AS CD_AVISO_CIRURGIA
                ,PRES.CD_PRESTADOR AS CD_PRESTADOR
                ,PRES.NM_PRESTADOR AS NM_PRESTADOR
                ,ITRF.CD_PRO_FAT AS CD_PRO_FAT
                ,PRFT.DS_PRO_FAT AS DS_CIRURGIA
                ,ITRF.DT_LANCAMENTO AS DT_REALIZACAO
                ,ITRF.HR_LANCAMENTO AS HR_REALIZACAO
                ,PACT.NM_PACIENTE AS NM_PACIENTE
                ,ATEN.CD_ATENDIMENTO AS CD_ATENDIMENTO
                ,CONV.NM_CONVENIO AS NM_CONVENIO
                ,ATIM.DS_ATI_MED AS DS_ATI_MED
                ,ITRF.CD_REG_FAT AS CONTA
                ,NULL AS LANC_CIR
                ,ITRF.CD_LANCAMENTO AS LANC_FAT
                , 'FATURAMENTO' AS ORIGEM

                FROM ITREG_FAT  ITRF

                INNER JOIN REG_FAT  RFAT ON ITRF.CD_REG_FAT = RFAT.CD_REG_FAT
                LEFT JOIN ITLAN_MED ITLM ON (ITLM.CD_REG_FAT = ITRF.CD_REG_FAT AND ITLM.CD_LANCAMENTO = ITRF.CD_LANCAMENTO)
                LEFT JOIN PRESTADOR PRES ON Nvl(ITLM.CD_PRESTADOR, ITRF.CD_PRESTADOR)  = PRES.CD_PRESTADOR
                LEFT JOIN ATI_MED ATIM ON Nvl(ITLM.CD_ATI_MED,ITRF.CD_ATI_MED)  = ATIM.CD_ATI_MED
                INNER JOIN PRO_FAT PRFT ON ITRF.CD_PRO_FAT = PRFT.CD_PRO_FAT
                INNER JOIN ATENDIME ATEN ON ATEN.CD_ATENDIMENTO = RFAT.CD_ATENDIMENTO
                INNER JOIN PACIENTE PACT ON PACT.CD_PACIENTE = ATEN.CD_PACIENTE
                INNER JOIN CONVENIO CONV ON RFAT.CD_CONVENIO = CONV.CD_CONVENIO

                WHERE to_char(ITRF.DT_LANCAMENTO,'YYYY-MM-DD') = '$data'
                AND ((ITRF.TP_MVTO = 'Faturamento' AND ITLM.CD_PRESTADOR IS NOT NULL)  OR (ITRF.CD_SETOR = 3 AND ITRF.CD_PRESTADOR IS NOT NULL AND ITRF.CD_PRO_FAT <> 40811026 ))
            --AND ITRF.CD_MVTO IS NOT NULL



            ) R


            UNION


            SELECT

            R.CD_AVISO_CIRURGIA
            , R.CD_PRESTADOR ----
            , R.NM_PRESTADOR  -----
            , R.CD_PRO_FAT
            , R.DS_CIRURGIA
            , R.DT_REALIZACAO
            , R.HR_REALIZACAO
            , R.NM_PACIENTE
            , R.CD_ATENDIMENTO
            , R.NM_CONVENIO
            , R.DS_ATI_MED   ----
            , R.CONTA
            , R.LANC_CIR
            , R.LANC_FAT
            , R.ORIGEM
            , NVL(R.LANC_CIR,R.LANC_FAT) AS LANCAMENTO
            , (R.CD_ATENDIMENTO||','||R.CONTA||','||NVL(R.LANC_CIR,R.LANC_FAT)||','||R.CD_PRESTADOR ) AS CHAVE


            FROM (

                SELECT

                Q1.CD_AVISO_CIRURGIA
                , Q1.CD_PRESTADOR
                , NM_PRESTADOR
                , Q1.CD_PRO_FAT
                , Q1.DS_CIRURGIA
                , Q1.DT_REALIZACAO
                , Q1.HR_REALIZACAO
                , Q1.NM_PACIENTE
                , Q1.CD_ATENDIMENTO
                , Q1.NM_CONVENIO
                , Q1.DS_ATI_MED
                , Q1.CONTA
                --, (SELECT RF.CD_LANCAMENTO FROM ITREG_FAT RF WHERE RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.CD_MVTO = Q1.CD_AVISO_CIRURGIA ) AS LANC_CIR
                , (SELECT MAX(RF.CD_LANCAMENTO) FROM ITREG_FAT RF, ITLAN_MED ITLM WHERE (RF.CD_LANCAMENTO = ITLM.CD_LANCAMENTO AND RF.CD_REG_FAT = ITLM.CD_REG_FAT) AND RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.CD_MVTO = Q1.CD_AVISO_CIRURGIA AND ITLM.CD_PRESTADOR =  Q1.CD_PRESTADOR) AS LANC_CIR
                , (SELECT MIN(RF.CD_LANCAMENTO) FROM ITREG_FAT RF WHERE RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.TP_MVTO = 'Faturamento' ) AS LANC_FAT
                , 'CIRURGIA' AS ORIGEM




                FROM (
                    SELECT
                    AVISO_CIRURGIA.CD_AVISO_CIRURGIA CD_AVISO_CIRURGIA
                    ,PRESTADOR.CD_PRESTADOR CD_PRESTADOR
                    ,NVL(PRESTADOR.NM_PRESTADOR,'NAO INFORMADO') NM_PRESTADOR
                    ,CIRURGIA.CD_PRO_FAT
                    ,CIRURGIA.DS_CIRURGIA DS_CIRURGIA
                    ,TRUNC(AVISO_CIRURGIA.DT_REALIZACAO) DT_REALIZACAO
                    , AVISO_CIRURGIA.DT_REALIZACAO HR_REALIZACAO
                    ,AVISO_CIRURGIA.NM_PACIENTE NM_PACIENTE
                    ,AVISO_CIRURGIA.CD_ATENDIMENTO CD_ATENDIMENTO
                    ,CONVENIO.NM_CONVENIO NM_CONVENIO
                    ,NVL(ATI_MED.DS_ATI_MED,'NAO INFORMADO') DS_ATI_MED
                    --,(SELECT ITRF.CD_REG_FAT FROM ITREG_FAT ITRF INNER JOIN REG_FAT RF ON ITRF.CD_REG_FAT = ITRF.CD_REG_FAT WHERE RF.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND ITRF.CD_PRO_FAT = CIRURGIA.CD_PRO_FAT ) AS CONTA
                    ,(SELECT MAX(RF.CD_REG_FAT) FROM REG_FAT RF WHERE RF.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND RF.CD_CONVENIO = CONVENIO.CD_CONVENIO AND (AVISO_CIRURGIA.DT_REALIZACAO >= RF.DT_INICIO AND AVISO_CIRURGIA.DT_REALIZACAO <= RF.DT_FINAL) ) AS CONTA
                    FROM



                    REG_FAT    RF1
                    ,ITREG_FAT    IT1
                    , (
                        SELECT P_A.CD_PRESTADOR,
                        A_M.CD_ATI_MED,
                        A_M.DS_ATI_MED,
                        P_A.CD_LANCAMENTO,
                        P_A.CD_REG_FAT
                        FROM DBAMV.ITLAN_MED P_A,
                        DBAMV.ATI_MED A_M
                        WHERE A_M.CD_ATI_MED = P_A.CD_ATI_MED

            --       ORDER BY A_M.NR_ORDEM_APRESENTACAO
                    ) ITLAN -->PDA 101978
                    ,DBAMV.ATI_MED ATI_MED
                    ,DBAMV.PRESTADOR PRESTADOR

                    ,DBAMV.AVISO_CIRURGIA AVISO_CIRURGIA
                    ,DBAMV.CIRURGIA_AVISO CIRURGIA_AVISO
                    ,DBAMV.CIRURGIA CIRURGIA
                    ,DBAMV.CEN_CIR CEN_CIR
                    ,DBAMV.CONVENIO CONVENIO
                    ,Dbamv.Empresa_Convenio
                    Where Empresa_Convenio.Cd_Convenio = Convenio.Cd_Convenio
                    And Empresa_Convenio.Cd_Multi_Empresa = 1
                    AND IT1.CD_REG_FAT = RF1.CD_REG_FAT
                    AND RF1.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND RF1.CD_CONVENIO = CONVENIO.CD_CONVENIO
                    AND (AVISO_CIRURGIA.DT_REALIZACAO >= RF1.DT_INICIO AND AVISO_CIRURGIA.DT_REALIZACAO <= RF1.DT_FINAL)

                    And ITLAN.CD_PRESTADOR = PRESTADOR.CD_PRESTADOR(+)
                    AND ITLAN.CD_ATI_MED = ATI_MED.CD_ATI_MED(+)
                    AND RF1.CD_REG_FAT = ITLAN.CD_REG_FAT
                    AND IT1.CD_LANCAMENTO = ITLAN.CD_LANCAMENTO


                    AND AVISO_CIRURGIA.TP_SITUACAO = 'R'
                    AND AVISO_CIRURGIA.CD_CEN_CIR = CEN_CIR.CD_CEN_CIR
                    AND AVISO_CIRURGIA.CD_AVISO_CIRURGIA = CIRURGIA_AVISO.CD_AVISO_CIRURGIA
                    --  AND CIRURGIA_AVISO.CD_CIRURGIA_AVISO = CD_CIRURGIA_AVISO (+)
                    AND CIRURGIA_AVISO.CD_CIRURGIA = CIRURGIA.CD_CIRURGIA
                    AND IT1.CD_MVTO  = AVISO_CIRURGIA.CD_AVISO_CIRURGIA

                    AND to_char(AVISO_CIRURGIA.DT_REALIZACAO,'YYYY-MM-DD') = '$data'
                    AND CIRURGIA_AVISO.CD_CONVENIO = CONVENIO.CD_CONVENIO(+)
                    AND AVISO_CIRURGIA.CD_MULTI_EMPRESA = 1
                    AND ATI_MED.CD_ATI_MED <> 06





                )  Q1



            ) R





        ";


        $retorno = Cirurgias::conexao($sql);



        Return $retorno;
    }

    public static function getCirurgiasByAtendimento($atendimento){



        $sql = "


        SELECT

            R.CD_AVISO_CIRURGIA
            , R.CD_PRESTADOR
            , R.NM_PRESTADOR
            , R.CD_PRO_FAT
            , R.DS_CIRURGIA
            , R.DT_REALIZACAO
            , R.HR_REALIZACAO
            , R.NM_PACIENTE
            , R.CD_ATENDIMENTO
            , R.NM_CONVENIO
            , R.DS_ATI_MED
            , R.CONTA
            , R.LANC_CIR
            , R.LANC_FAT
            , R.ORIGEM
            , NVL(R.LANC_CIR,R.LANC_FAT) AS LANCAMENTO
            , (R.CD_ATENDIMENTO||','||R.CONTA||','||NVL(R.LANC_CIR,R.LANC_FAT)||','||R.CD_PRESTADOR ) AS CHAVE


            FROM (

                SELECT

                Q1.CD_AVISO_CIRURGIA
                , Q1.CD_PRESTADOR
                , NM_PRESTADOR
                , Q1.CD_PRO_FAT
                , Q1.DS_CIRURGIA
                , Q1.DT_REALIZACAO
                , Q1.HR_REALIZACAO
                , Q1.NM_PACIENTE
                , Q1.CD_ATENDIMENTO
                , Q1.NM_CONVENIO
                , Q1.DS_ATI_MED
                , Q1.CONTA
                --, (SELECT RF.CD_LANCAMENTO FROM ITREG_FAT RF WHERE RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.CD_MVTO = Q1.CD_AVISO_CIRURGIA ) AS LANC_CIR
                , (SELECT MAX(RF.CD_LANCAMENTO) FROM ITREG_FAT RF, ITLAN_MED ITLM WHERE (RF.CD_LANCAMENTO = ITLM.CD_LANCAMENTO AND RF.CD_REG_FAT = ITLM.CD_REG_FAT) AND RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.CD_MVTO = Q1.CD_AVISO_CIRURGIA AND ITLM.CD_PRESTADOR =  Q1.CD_PRESTADOR) AS LANC_CIR
                , (SELECT MIN(RF.CD_LANCAMENTO) FROM ITREG_FAT RF WHERE RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.TP_MVTO = 'Faturamento' ) AS LANC_FAT
                , 'CIRURGIA' AS ORIGEM




                FROM (
                    SELECT
                    AVISO_CIRURGIA.CD_AVISO_CIRURGIA CD_AVISO_CIRURGIA
                    ,PRESTADOR.CD_PRESTADOR CD_PRESTADOR
                    ,NVL(PRESTADOR.NM_PRESTADOR,'NAO INFORMADO') NM_PRESTADOR
                    ,CIRURGIA.CD_PRO_FAT
                    ,CIRURGIA.DS_CIRURGIA DS_CIRURGIA
                    ,TRUNC(AVISO_CIRURGIA.DT_REALIZACAO) DT_REALIZACAO
                    , AVISO_CIRURGIA.DT_REALIZACAO HR_REALIZACAO
                    ,AVISO_CIRURGIA.NM_PACIENTE NM_PACIENTE
                    ,AVISO_CIRURGIA.CD_ATENDIMENTO CD_ATENDIMENTO
                    ,CONVENIO.NM_CONVENIO NM_CONVENIO
                    ,NVL(ATI_MED.DS_ATI_MED,'NAO INFORMADO') DS_ATI_MED
                    --,(SELECT ITRF.CD_REG_FAT FROM ITREG_FAT ITRF INNER JOIN REG_FAT RF ON ITRF.CD_REG_FAT = ITRF.CD_REG_FAT WHERE RF.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND ITRF.CD_PRO_FAT = CIRURGIA.CD_PRO_FAT ) AS CONTA
                    ,(SELECT MAX(RF.CD_REG_FAT) FROM REG_FAT RF WHERE RF.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND RF.CD_CONVENIO = CONVENIO.CD_CONVENIO AND (AVISO_CIRURGIA.DT_REALIZACAO >= RF.DT_INICIO AND AVISO_CIRURGIA.DT_REALIZACAO <= RF.DT_FINAL) ) AS CONTA
                    FROM

                    (SELECT P_A.CD_PRESTADOR,
                    A_M.CD_ATI_MED,
                    A_M.DS_ATI_MED,
                    P_A.CD_CIRURGIA_AVISO,
                    P_A.CD_AVISO_CIRURGIA,
                    P_A.CD_CIRURGIA
                    FROM DBAMV.PRESTADOR_AVISO P_A,
                    DBAMV.ATI_MED A_M
                    WHERE A_M.CD_ATI_MED = P_A.CD_ATI_MED

                    ORDER BY A_M.NR_ORDEM_APRESENTACAO
                    ) PRESTADOR_AVISO -->PDA 101978
                    ,DBAMV.ATI_MED ATI_MED
                    ,DBAMV.PRESTADOR PRESTADOR
                    ,DBAMV.AVISO_CIRURGIA AVISO_CIRURGIA
                    ,DBAMV.CIRURGIA_AVISO CIRURGIA_AVISO
                    ,DBAMV.CIRURGIA CIRURGIA
                    ,DBAMV.CEN_CIR CEN_CIR
                    ,DBAMV.CONVENIO CONVENIO
                    ,Dbamv.Empresa_Convenio
                    Where Empresa_Convenio.Cd_Convenio = Convenio.Cd_Convenio
                    And Empresa_Convenio.Cd_Multi_Empresa = 1
                    And PRESTADOR_AVISO.CD_PRESTADOR = PRESTADOR.CD_PRESTADOR(+)
                    AND PRESTADOR_AVISO.CD_ATI_MED = ATI_MED.CD_ATI_MED(+)
                    AND AVISO_CIRURGIA.TP_SITUACAO = 'R'
                    AND AVISO_CIRURGIA.CD_CEN_CIR = CEN_CIR.CD_CEN_CIR
                    AND AVISO_CIRURGIA.CD_AVISO_CIRURGIA = CIRURGIA_AVISO.CD_AVISO_CIRURGIA
                    AND CIRURGIA_AVISO.CD_CIRURGIA_AVISO = PRESTADOR_AVISO.CD_CIRURGIA_AVISO(+)
                    AND CIRURGIA_AVISO.CD_CIRURGIA = CIRURGIA.CD_CIRURGIA
                    AND CIRURGIA_AVISO.CD_CONVENIO = CONVENIO.CD_CONVENIO(+)
                    AND AVISO_CIRURGIA.CD_MULTI_EMPRESA = 1
                    AND ATI_MED.CD_ATI_MED <> 06

                    AND AVISO_CIRURGIA.CD_ATENDIMENTO = '$atendimento'

                    ORDER BY AVISO_CIRURGIA.CD_AVISO_CIRURGIA
                        ,ATI_MED.NR_ORDEM_APRESENTACAO -->PDA 101978


                )  Q1




                UNION ALL

                SELECT
                ITRF.CD_MVTO AS CD_AVISO_CIRURGIA
                ,PRES.CD_PRESTADOR AS CD_PRESTADOR
                ,PRES.NM_PRESTADOR AS NM_PRESTADOR
                ,ITRF.CD_PRO_FAT AS CD_PRO_FAT
                ,PRFT.DS_PRO_FAT AS DS_CIRURGIA
                ,ITRF.DT_LANCAMENTO AS DT_REALIZACAO
                ,ITRF.HR_LANCAMENTO AS HR_REALIZACAO
                ,PACT.NM_PACIENTE AS NM_PACIENTE
                ,ATEN.CD_ATENDIMENTO AS CD_ATENDIMENTO
                ,CONV.NM_CONVENIO AS NM_CONVENIO
                ,ATIM.DS_ATI_MED AS DS_ATI_MED
                ,ITRF.CD_REG_FAT AS CONTA
                ,NULL AS LANC_CIR
                ,ITRF.CD_LANCAMENTO AS LANC_FAT
                , 'FATURAMENTO' AS ORIGEM

                FROM ITREG_FAT  ITRF

                INNER JOIN REG_FAT  RFAT ON ITRF.CD_REG_FAT = RFAT.CD_REG_FAT
                LEFT JOIN ITLAN_MED ITLM ON (ITLM.CD_REG_FAT = ITRF.CD_REG_FAT AND ITLM.CD_LANCAMENTO = ITRF.CD_LANCAMENTO)
                LEFT JOIN PRESTADOR PRES ON Nvl(ITLM.CD_PRESTADOR, ITRF.CD_PRESTADOR)  = PRES.CD_PRESTADOR
                LEFT JOIN ATI_MED ATIM ON Nvl(ITLM.CD_ATI_MED,ITRF.CD_ATI_MED)  = ATIM.CD_ATI_MED
                INNER JOIN PRO_FAT PRFT ON ITRF.CD_PRO_FAT = PRFT.CD_PRO_FAT
                INNER JOIN ATENDIME ATEN ON ATEN.CD_ATENDIMENTO = RFAT.CD_ATENDIMENTO
                INNER JOIN PACIENTE PACT ON PACT.CD_PACIENTE = ATEN.CD_PACIENTE
                INNER JOIN CONVENIO CONV ON RFAT.CD_CONVENIO = CONV.CD_CONVENIO

                WHERE ATEN.CD_ATENDIMENTO = '$atendimento'
                AND ((ITRF.TP_MVTO = 'Faturamento' AND ITLM.CD_PRESTADOR IS NOT NULL)  OR (ITRF.CD_SETOR = 3 AND ITRF.CD_PRESTADOR IS NOT NULL AND ITRF.CD_PRO_FAT <> 40811026 ))
            --AND ITRF.CD_MVTO IS NOT NULL



            ) R


            UNION


            SELECT

            R.CD_AVISO_CIRURGIA
            , R.CD_PRESTADOR ----
            , R.NM_PRESTADOR  -----
            , R.CD_PRO_FAT
            , R.DS_CIRURGIA
            , R.DT_REALIZACAO
            , R.HR_REALIZACAO
            , R.NM_PACIENTE
            , R.CD_ATENDIMENTO
            , R.NM_CONVENIO
            , R.DS_ATI_MED   ----
            , R.CONTA
            , R.LANC_CIR
            , R.LANC_FAT
            , R.ORIGEM
            , NVL(R.LANC_CIR,R.LANC_FAT) AS LANCAMENTO
            , (R.CD_ATENDIMENTO||','||R.CONTA||','||NVL(R.LANC_CIR,R.LANC_FAT)||','||R.CD_PRESTADOR ) AS CHAVE


            FROM (

                SELECT

                Q1.CD_AVISO_CIRURGIA
                , Q1.CD_PRESTADOR
                , NM_PRESTADOR
                , Q1.CD_PRO_FAT
                , Q1.DS_CIRURGIA
                , Q1.DT_REALIZACAO
                , Q1.HR_REALIZACAO
                , Q1.NM_PACIENTE
                , Q1.CD_ATENDIMENTO
                , Q1.NM_CONVENIO
                , Q1.DS_ATI_MED
                , Q1.CONTA
                --, (SELECT RF.CD_LANCAMENTO FROM ITREG_FAT RF WHERE RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.CD_MVTO = Q1.CD_AVISO_CIRURGIA ) AS LANC_CIR
                , (SELECT MAX(RF.CD_LANCAMENTO) FROM ITREG_FAT RF, ITLAN_MED ITLM WHERE (RF.CD_LANCAMENTO = ITLM.CD_LANCAMENTO AND RF.CD_REG_FAT = ITLM.CD_REG_FAT) AND RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.CD_MVTO = Q1.CD_AVISO_CIRURGIA AND ITLM.CD_PRESTADOR =  Q1.CD_PRESTADOR) AS LANC_CIR
                , (SELECT MIN(RF.CD_LANCAMENTO) FROM ITREG_FAT RF WHERE RF.CD_REG_FAT = Q1.CONTA AND RF.CD_PRO_FAT = Q1.CD_PRO_FAT AND RF.TP_MVTO = 'Faturamento' ) AS LANC_FAT
                , 'CIRURGIA' AS ORIGEM




                FROM (
                    SELECT
                    AVISO_CIRURGIA.CD_AVISO_CIRURGIA CD_AVISO_CIRURGIA
                    ,PRESTADOR.CD_PRESTADOR CD_PRESTADOR
                    ,NVL(PRESTADOR.NM_PRESTADOR,'NAO INFORMADO') NM_PRESTADOR
                    ,CIRURGIA.CD_PRO_FAT
                    ,CIRURGIA.DS_CIRURGIA DS_CIRURGIA
                    ,TRUNC(AVISO_CIRURGIA.DT_REALIZACAO) DT_REALIZACAO
                    , AVISO_CIRURGIA.DT_REALIZACAO HR_REALIZACAO
                    ,AVISO_CIRURGIA.NM_PACIENTE NM_PACIENTE
                    ,AVISO_CIRURGIA.CD_ATENDIMENTO CD_ATENDIMENTO
                    ,CONVENIO.NM_CONVENIO NM_CONVENIO
                    ,NVL(ATI_MED.DS_ATI_MED,'NAO INFORMADO') DS_ATI_MED
                    --,(SELECT ITRF.CD_REG_FAT FROM ITREG_FAT ITRF INNER JOIN REG_FAT RF ON ITRF.CD_REG_FAT = ITRF.CD_REG_FAT WHERE RF.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND ITRF.CD_PRO_FAT = CIRURGIA.CD_PRO_FAT ) AS CONTA
                    ,(SELECT MAX(RF.CD_REG_FAT) FROM REG_FAT RF WHERE RF.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND RF.CD_CONVENIO = CONVENIO.CD_CONVENIO AND (AVISO_CIRURGIA.DT_REALIZACAO >= RF.DT_INICIO AND AVISO_CIRURGIA.DT_REALIZACAO <= RF.DT_FINAL) ) AS CONTA
                    FROM



                    REG_FAT    RF1
                    ,ITREG_FAT    IT1
                    , (
                        SELECT P_A.CD_PRESTADOR,
                        A_M.CD_ATI_MED,
                        A_M.DS_ATI_MED,
                        P_A.CD_LANCAMENTO,
                        P_A.CD_REG_FAT
                        FROM DBAMV.ITLAN_MED P_A,
                        DBAMV.ATI_MED A_M
                        WHERE A_M.CD_ATI_MED = P_A.CD_ATI_MED

            --       ORDER BY A_M.NR_ORDEM_APRESENTACAO
                    ) ITLAN -->PDA 101978
                    ,DBAMV.ATI_MED ATI_MED
                    ,DBAMV.PRESTADOR PRESTADOR

                    ,DBAMV.AVISO_CIRURGIA AVISO_CIRURGIA
                    ,DBAMV.CIRURGIA_AVISO CIRURGIA_AVISO
                    ,DBAMV.CIRURGIA CIRURGIA
                    ,DBAMV.CEN_CIR CEN_CIR
                    ,DBAMV.CONVENIO CONVENIO
                    ,Dbamv.Empresa_Convenio
                    Where Empresa_Convenio.Cd_Convenio = Convenio.Cd_Convenio
                    And Empresa_Convenio.Cd_Multi_Empresa = 1
                    AND IT1.CD_REG_FAT = RF1.CD_REG_FAT
                    AND RF1.CD_ATENDIMENTO = AVISO_CIRURGIA.CD_ATENDIMENTO AND RF1.CD_CONVENIO = CONVENIO.CD_CONVENIO
                    AND (AVISO_CIRURGIA.DT_REALIZACAO >= RF1.DT_INICIO AND AVISO_CIRURGIA.DT_REALIZACAO <= RF1.DT_FINAL)

                    And ITLAN.CD_PRESTADOR = PRESTADOR.CD_PRESTADOR(+)
                    AND ITLAN.CD_ATI_MED = ATI_MED.CD_ATI_MED(+)
                    AND RF1.CD_REG_FAT = ITLAN.CD_REG_FAT
                    AND IT1.CD_LANCAMENTO = ITLAN.CD_LANCAMENTO


                    AND AVISO_CIRURGIA.TP_SITUACAO = 'R'
                    AND AVISO_CIRURGIA.CD_CEN_CIR = CEN_CIR.CD_CEN_CIR
                    AND AVISO_CIRURGIA.CD_AVISO_CIRURGIA = CIRURGIA_AVISO.CD_AVISO_CIRURGIA
                    --  AND CIRURGIA_AVISO.CD_CIRURGIA_AVISO = CD_CIRURGIA_AVISO (+)
                    AND CIRURGIA_AVISO.CD_CIRURGIA = CIRURGIA.CD_CIRURGIA
                    AND IT1.CD_MVTO  = AVISO_CIRURGIA.CD_AVISO_CIRURGIA


                    AND CIRURGIA_AVISO.CD_CONVENIO = CONVENIO.CD_CONVENIO(+)
                    AND AVISO_CIRURGIA.CD_MULTI_EMPRESA = 1
                    AND ATI_MED.CD_ATI_MED <> 06


                    AND AVISO_CIRURGIA.CD_ATENDIMENTO = '$atendimento'


                )  Q1




            ) R





        ";


        $retorno = Cirurgias::conexao($sql);



        Return $retorno;
    }

    public static function getByChave($chave){

        $sql= "
        SELECT

        CD_ATENDIMENTO,
        CD_PRO_FAT,
        CD_AVISO_CIRURGIA,
        CD_MVTO,
        DS_CIRURGIA,
        NM_CONVENIO,
        NM_PACIENTE,
        OUTRAS_CIRURGIAS,
        NM_PRESTADOR,
        CD_PRESTADOR,
        DS_ATI_MED,
        DT_REALIZACAO,
        TP_CIRURGIA,
        CD_LANCAMENTO,
        CONTA,
        (CD_ATENDIMENTO||','||CONTA||','||CD_LANCAMENTO||','||CD_PRESTADOR) AS CHAVE



        FROM (

        SELECT
        AA.CD_ATENDIMENTO
        ,AD.CD_PRO_FAT
        ,AB.CD_AVISO_CIRURGIA
        ,ag.cd_mvto
        ,AD.DS_CIRURGIA
        ,AF.NM_CONVENIO
        ,AB.NM_PACIENTE
        ,Dbamv.Fnc_Fscc_Outras_Cirurgias_Av(AB.CD_AVISO_CIRURGIA) OUTRAS_CIRURGIAS
        ,AI.NM_PRESTADOR
        ,AI.CD_PRESTADOR
        ,AJ.DS_ATI_MED
        ,AB.DT_REALIZACAO
        ,AD.TP_CIRURGIA
        ,AG.CD_LANCAMENTO
        ,AE.cd_reg_fat as CONTA
        --,(SELECT ITF.CD_LANCAMENTO FROM REG_FAT RF
        --  INNER JOIN ITREG_FAT ITF ON RF.CD_REG_FAT = ITF.CD_REG_FAT WHERE RF.CD_ATENDIMENTO = AA.CD_ATENDIMENTO AND AD.CD_PRO_FAT = ITF.CD_PRO_FAT

        --AND To_Char(AB.DT_REALIZACAO,'DD.MM.YYYY') >= To_Char(RF.DT_INICIO,'DD.MM.YYYY') AND To_Char(AB.DT_REALIZACAO,'DD.MM.YYYY') <= To_Char(RF.DT_FINAL,'DD.MM.YYYY')
        --) AS CHAVE

        FROM
        ATENDIME          AA
        ,AVISO_CIRURGIA   AB
        ,CIRURGIA_AVISO   AC
        ,CIRURGIA         AD
        ,REG_FAT          AE
        ,CONVENIO         AF
        ,ITREG_FAT        AG
        ,PRESTADOR_AVISO  AH
        ,PRESTADOR        AI
        ,ATI_MED          AJ

        WHERE AA.CD_ATENDIMENTO     = AB.CD_ATENDIMENTO
        AND AB.CD_AVISO_CIRURGIA    = AC.CD_AVISO_CIRURGIA
        AND AD.CD_CIRURGIA          = AC.CD_CIRURGIA
        AND AA.CD_ATENDIMENTO       = AE.CD_ATENDIMENTO
        AND AC.CD_CONVENIO          = AF.CD_CONVENIO
        AND AE.CD_REG_FAT           = AG.CD_REG_FAT
        AND AD.CD_PRO_FAT           = AG.CD_PRO_FAT
        AND AB.CD_AVISO_CIRURGIA    = AH.CD_AVISO_CIRURGIA
        AND AC.CD_CIRURGIA_AVISO    = AH.CD_CIRURGIA_AVISO
        AND AH.CD_PRESTADOR         = AI.CD_PRESTADOR
        AND AH.CD_ATI_MED           = AJ.CD_ATI_MED

        --AND AG.CD_GRU_FAT           = 7
        AND AA.CD_MULTI_EMPRESA     = 1
        AND AB.TP_SITUACAO          = 'R'
        AND AC.SN_PRINCIPAL         = 'S'
        AND AJ.TP_FUNCAO            in ( 'C', 'A' )  --  e cirurgi?o -- Anestesista Auxiliar NAO entra

        --AND to_char(AB.DT_REALIZACAO,'YYYY-MM-DD') = ''

        and ( (AB.CD_AVISO_CIRURGIA = ag.cd_mvto)   or  -- aviso de cirurgia na conta
            (  AB.CD_AVISO_CIRURGIA NOT IN (select cd_mvto from itreg_fat where cd_mvto  = AB.CD_AVISO_CIRURGIA and tp_mvto = 'Cirurgia' )
            and Ag.Tp_Mvto = 'Faturamento') )
        GROUP BY

        AA.CD_ATENDIMENTO
        ,AD.CD_PRO_FAT
        ,AD.DS_CIRURGIA
        ,AF.NM_CONVENIO
        ,AB.NM_PACIENTE
        ,Dbamv.Fnc_Fscc_Outras_Cirurgias_Av(AB.CD_AVISO_CIRURGIA)
        ,AI.NM_PRESTADOR
        ,AI.CD_PRESTADOR
        ,AJ.DS_ATI_MED
        ,AB.DT_REALIZACAO
        ,AD.TP_CIRURGIA
        ,AG.CD_LANCAMENTO
        ,AE.CD_REG_FAT
        ,AB.CD_AVISO_CIRURGIA
        ,ag.cd_mvto


        ORDER BY

        AA.CD_ATENDIMENTO

        )

        where (CD_ATENDIMENTO||','||CONTA||','||CD_LANCAMENTO||','||CD_PRESTADOR) = '$chave'





        ";


        $retorno = Cirurgias::conexao($sql);

        Return $retorno;
    }
}
