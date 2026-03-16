<?php

namespace App\Http\Controllers;

use App\Models\extrato;
use App\Models\Agenda;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Cirurgias;
use App\Models\Historico;
use App\Models\Repasse;
use Illuminate\Support\Facades\Auth;
use DB;

class ApiController extends Controller
{
    public function index(Request $request)
    {


        if($request->data_ini){
            $data_ini = $request->data_ini;
            $data_fim = $request->data_fim;
        }else{
            $data_ini = date('2020-01-01');
            $data_fim = date('Y-m-d');
        }

        $cd_prestador = $request->cd_prestador;

        if( strpos($cd_prestador, ',')){
            $cd_prestador = explode(',', $cd_prestador);

            $dados = Repasse::whereIn('CD_PRESTADOR', $cd_prestador)
                        ->whereBetween('DT_ATENDIMENTO',[$data_ini, $data_fim])
                        ->orderBy('DT_ATENDIMENTO', 'ASC')
                        ->get();
        }else{


            $dados = Repasse::where('CD_PRESTADOR', $cd_prestador)
                        ->whereBetween('DT_ATENDIMENTO',[$data_ini, $data_fim])
                        ->orderBy('DT_ATENDIMENTO', 'ASC')
                        ->get();

        }




        //dd($dados);

         $total = [];
         $prestadores = [];

         foreach($dados as $key => $dado){

            if(!in_array($dado->PRESTADOR, $prestadores)){
                $prestadores[] = $dado->PRESTADOR;
                $total[]['NM_PRESTADOR'] = $dado->PRESTADOR;
            }



         }

         //agrupar dados por data
         //$dados2 = $dados->groupBy('DT_ATENDIMENTO')->toArray();

         $data['lista'] = $dados;
         $data['totais'] = $total;



         return response()->json($data, 200);
    }

    public function agenda(Request $request){

        $agenda = Agenda::getByPrestador($request->cd_prestador);
        $events = [];


        foreach($agenda as $key => $event){
            $events[$key]['start'] = utf8_encode(str_replace(' ','T',$event['PAR_HORA_INICIO']));
            $events[$key]['end'] = utf8_encode(str_replace(' ','T',$event['PAR_HORA_FIM'])) ;
            $events[$key]['id'] = utf8_encode($event['PAR_CD_ATENDIMENTO']);
            $events[$key]['title'] = utf8_encode($event['PAR_NM_TITULO'] . "\n". $event['EXT_02_CIRURGIA']);
            $events[$key]['description'] = utf8_encode($event['EXT_02_CIRURGIA']);
            $events[$key]['color'] = utf8_encode($event['PAR_CD_ATENDIMENTO'] ? '#1ab394' : '#e83e8c');
        }


        //$events = json_encode($events);
        $data['lista'] = $events;


        return  response()->json($data, 200);

    }

    public function parecer(Request $request){

        $especialidade = strtoupper($request->especialidade);

        $pareceres = Cirurgias::getParecer($especialidade);


        $data1 = [];


        foreach($pareceres as $key => $parecer){
            $data1[$key] = [

                'CD_PARECER_MEDICO' => utf8_encode($parecer['CD_PARECER_MEDICO']),
                'CD_PARECER_MEDICO' => utf8_encode($parecer['CD_PARECER_MEDICO']),
                'CODIGO_DO_ATENDIMENTO' => utf8_encode($parecer['CODIGO_DO_ATENDIMENTO']),
                'TIPO_ATENDIMENTO' => utf8_encode($parecer['TIPO_ATENDIMENTO']),
                'DATA_SOLICITACAO' => utf8_encode($parecer['DATA_SOLICITACAO']),
                'NOME_DO_PACIENTE' => utf8_encode($parecer['NOME_DO_PACIENTE']),
                'CD_PACIENTE' => utf8_encode($parecer['CD_PACIENTE']),
                'NOME_DO_SETOR' => utf8_encode($parecer['NOME_DO_SETOR']),
                'NOME_DO_LEITO' => utf8_encode($parecer['NOME_DO_LEITO']),
                'NOME_DO_PRESTADOR_SOLICITANTE' => utf8_encode($parecer['NOME_DO_PRESTADOR_SOLICITANTE']),
                'STATUS_SITUACAO' => utf8_encode($parecer['STATUS_SITUACAO']),

            ];
        };

        $data['lista'] = $data1;


        return response()->json($data, 200);


    }
}
