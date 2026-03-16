<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Agendamento;
use Illuminate\Http\Request;
use DateTime;

class AgendamentoController extends Controller
{
    //
    public function agendamento(){

        $agendamentos = Agendamento::getAll();
        $lista = Agendamento::getLista();

        //dd($lista);

        return view('backend.agendamento.index', compact('agendamentos','lista'));

    }


    public function getHistorico(Request $request){

        $historicos = Agendamento::getHistorico($request->aviso);
        $data = [];



        foreach($historicos as $key => $historico){
            $data[$key] = [
                'DT_CONTATO' => $historico['DT_CONTATO'],
                'DS_ASSUNTO' => utf8_encode($historico['DS_ASSUNTO']),
                'DS_CONTATO' => utf8_encode($historico['DS_CONTATO'])

            ];
        };

        return response()->json($data);


    }

}
