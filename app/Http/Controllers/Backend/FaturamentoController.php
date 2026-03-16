<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Cirurgias;
use App\Models\Historico;
use Illuminate\Http\Request;
use DB;

class FaturamentoController extends Controller
{
    //
    public function index(Request $request){


        if(isset($request->data)){
            $data = $request->data;
        }else{
            $data = date('Y-m-d');
        }

        $dados = Cirurgias::getCirurgias($data);

        foreach ($dados as $key => $value) {
           $dados[$key]['status'] =  $this->getStatus($value['CHAVE']);
        }

        $colection = collect($dados);



        $qtd_atend = $colection->groupBy('CD_ATENDIMENTO');
        $qtd_trab = 0;
        $qtd_concl = 0;
        $qtd_pend = 0;
        $groupStatus = $colection->groupBy('status');


        //agrupa por  status
        foreach ($qtd_atend as $key => $value) {
            $qtd_atend[$key] = $value->groupBy('status');


        }



        foreach ($qtd_atend as $key => $value) {

            //verifica se algum intem do atendimento sofreu alteração no status
            if($value->count() > 1 || !$value->get('Sem status cadastrado')){
                $qtd_trab ++;
            }

            if($value->get('PROCESSO COM FATURAMENTO DIRETO ENTRE O PROFISSIONAL E O CONVÊNIO')
            || $value->get('REPASSE GERADO')
            || $value->get('PROCESSO CIR DE URGÊNCIA(FOI NEGADA, NÃO POSSUI  PERTINÊNCIA TÊCNICA)')
            || $value->get('PROCESSO PROCEDIMENTO NÃO COMTEMPLA 2º AUXILIAR')
            || $value->get('PROCEDIMENTO SUBSTITUIDO PELO  MEDICO AUDITOR')
            || $value->get('PROCESSO  COM FATURAMENTO APENAS DA TAXA DE VIDEO')
            || $value->get('PROCESSO DA EQUIPE DR DAHER')
            || $value->get('PROCESSO PARTICULAR OU MEDSTAR')
            || $value->get('PROCESSO COM REPASSE GERADO')){
                $qtd_concl ++;
            }


        }

        $qtd_pend = $qtd_trab - $qtd_concl;


        return view('backend.faturamento.index', compact('dados','data','qtd_atend','groupStatus', 'qtd_trab', 'qtd_concl', 'qtd_pend'));

    }

    public function insert(Request $request){


        if(isset($request->atendimento)){
            $atendimento = $request->atendimento;
        }else{
            $atendimento = '';
        }

        $dados = Cirurgias::getCirurgiasByAtendimento($atendimento);

        foreach ($dados as $key => $value) {
           $dados[$key]['status'] =  $this->getStatus($value['CHAVE']);
        }

        //$colection = collect($dados);

        //dd($dados);


        return view('backend.faturamento.insert', compact('dados','atendimento'));

    }

    public function getStatus($chave){


        $status = DB::table('historicos')->select('status', DB::raw('MAX(id) as max_id'))->where('chave',$chave)->groupBy('status')->first();

        if($status){
            return $status->status;
        }else{
            return 'Sem status cadastrado';
        }

    }


    public function edit($id)
    {

        //
        $dados = Cirurgias::getByChave($id);



        $historico = Historico::where('chave', $id)->get();



        return view('backend.faturamento.edit', compact('dados','historico'));

    }

    public function store(Request $request)
    {

        $dados = $request->all();


        $historico = Historico::create($dados);


         return redirect()->route('admin.faturamento.edit', $request->chave);

    }


    public function relatorio(Request $request)
    {



         return view('backend.faturamento.relatorio');

    }
}
