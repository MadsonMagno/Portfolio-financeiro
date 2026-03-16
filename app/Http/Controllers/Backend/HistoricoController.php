<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Historico;

class HistoricoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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

        $dados = $request->all();


        $historico = Historico::create($dados);


         return redirect()->route('admin.pagamento.edit', $request->chave);

    }


    public function setHistorico(Request $request){

        $multi = stripos($request->all()['params']['chave'],'|');

        if($multi){

            $chaves = explode('|',$request->all()['params']['chave']);
            $valores = explode('|',$request->all()['params']['valores']);



            foreach ($chaves as $key => $chave) {

                if($chave != ''){

                    $dados = [
                        "chave" => $chave,
                        "status" => $request->all()['params']['status'],
                        "nota_fiscal" => $request->all()['params']['nota_fiscal'],
                        "data_pagamento" => $request->all()['params']['data_pagamento'],
                        "valor_pago" => $valores[$key],
                        "comentario" => $request->all()['params']['comentario'],
                    ];


                    //$dados = $request->all();
                    $historico = Historico::create($dados);
                }



            }


            $dados['multi'] = '1';

            return response()->json($dados);

        }else{

            $dados = [
                "chave" => $request->all()['params']['chave'],
                "status" => $request->all()['params']['status'],
                "nota_fiscal" => $request->all()['params']['nota_fiscal'],
                "data_pagamento" => $request->all()['params']['data_pagamento'],
                "valor_pago" => $request->all()['params']['valor_pago'],
                "comentario" => $request->all()['params']['comentario'],
            ];


            //$dados = $request->all();
            $historico = Historico::create($dados);

            return response()->json($dados);

        }




    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
