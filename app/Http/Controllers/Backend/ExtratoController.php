<?php

namespace App\Http\Controllers\Backend;

use App\Models\extrato;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Historico;
use App\Models\Repasse;
use Illuminate\Support\Facades\Auth;
use DB;

class ExtratoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {


        $data_ini = date('2019-01-01');
        $data_fim = date('Y-m-d');


        $dados = Repasse::where('CD_PRESTADOR', Auth::user()->cd_prestador)->get();

        //dd($dados[0]->status);

        $total['recebido'] = 0;
        $total['receber'] = 0;
        $total['processamento'] = 0;

         foreach($dados as $dado){
             if($dado->status == 'QT'){
                 $total['recebido'] += $dado->pago;
             }else if($dado->status == 'NG'){
                $total['processamento'] += $dado->pago;
             }else{
                $total['receber'] += $dado->pago;
             }
         }


        return view('backend.extrato.index', compact('dados','total','data_ini','data_fim'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        $data_ini = $request->data_ini;
        $data_fim = $request->data_fim;




        $dados = Repasse::where('CD_PRESTADOR', Auth::user()->cd_prestador)->whereBetween('DT_LANCAMENTO',[$data_ini, $data_fim])->get();

        //dd($dados[0]->status);

        $total['recebido'] = 0;
        $total['receber'] = 0;
        $total['processamento'] = 0;

         foreach($dados as $dado){
             if($dado->status == 'QT'){
                 $total['recebido'] += $dado->pago;
             }else if($dado->status == 'NG'){
                $total['processamento'] += $dado->pago;
             }else{
                $total['receber'] += $dado->pago;
             }
         }


        return view('backend.extrato.index', compact('dados','total','data_ini','data_fim'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\extrato  $extrato
     * @return \Illuminate\Http\Response
     */
    public function show(extrato $extrato)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\extrato  $extrato
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $dados = Repasse::where('chave', $id)->get();
        $historico = Historico::where('chave', $id)->get();

        return view('backend.extrato.edit', compact('dados','historico'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\extrato  $extrato
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, extrato $extrato)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\extrato  $extrato
     * @return \Illuminate\Http\Response
     */
    public function destroy(extrato $extrato)
    {
        //
    }

    public function recebido(){
        $user_id = Auth::user()->cd_prestador;

        $dados1 =  Historico::select('chave')->where('status','=','Quitado')->where('cd_prestador', $user_id)->get();

        $dados2 = [];

        foreach ($dados1 as $key => $value) {

            $dados2[] = $value->chave;
        }


        $dados = extrato::getWhereId($dados2);

        //dd($dados);

        foreach ($dados as $key => $value) {

            $dados[$key]['status'] = Historico::getStatus($dados[$key]['CHAVE']);
        }


        return view('backend.extrato.index', compact('dados'));
    }

    public function receber(){

        $user_id = Auth::user()->cd_prestador;

        $dados1 =  Historico::select('chave')->where('status','!=','Quitado')->where('cd_prestador', $user_id)->get();

        $dados2 = [];

        foreach ($dados1 as $key => $value) {

            $dados2[] = $value->chave;
        }


        $dados = extrato::getWhereId($dados2);

        foreach ($dados as $key => $value) {

            $dados[$key]['status'] = Historico::getStatus($dados[$key]['CHAVE']);
        }


        return view('backend.extrato.index', compact('dados'));
    }
}
