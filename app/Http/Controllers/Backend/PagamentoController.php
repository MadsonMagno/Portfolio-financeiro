<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Jobs\EnviarEmail;
use App\Mail\Planilha;
use App\Models\Auth\User;
use Illuminate\Http\Request;
use App\Models\Historico;
use App\Models\Pagamento;
use App\Models\Prestador;
use App\Models\Repasse;
use Illuminate\Support\Facades\Auth;
use Mail;
use DB;
use PDF;
use Illuminate\Support\Facades\Artisan;

class PagamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {



        if(isset($request->data_ini)){
            $data_ini = $request->data_ini;
            $data_fim = $request->data_fim;
            $data = $request->data;
            $prestador =  $request->prestador;
            $status =  $request->status;
            $tipo_prestador =  $request->tipo_prestador;

            /* if($status != '%%'){

                $ids = DB::table('historicos')->select('chave', DB::raw('MAX(id) as max_id'))->groupBy('chave')->get();

                $ids2 =[];

                //dd($ids2);

                foreach ($ids->all() as $key => $value) {
                    $ids2[$key] = $value->max_id;
                }

                $ids3 = DB::table('historicos')->select('chave')->wherein('id', $ids2)->where('status', $status)->get();


                $chaves = [];


                foreach ($ids3->all() as $key => $value) {
                    $chaves[$key] = $value->chave;
                }



                    if($prestador == '%%'){
                        $dados = Repasse::whereIn('chave', $chaves)->whereBetween($data, [$data_ini, $data_fim])->get();
                    }else{
                        $dados = Repasse::whereIn('chave', $chaves)->whereBetween($data, [$data_ini, $data_fim])->where($tipo_prestador,$prestador)->get();
                    }




                    //obter os valores de cada status
                    $grupos = $dados->groupBy('status');
                    foreach($grupos as $key => $grupo){
                        $grupos[$key] = $grupo->sum('pago');
                    }




                //$prestadores = '';
                $prestadores = $this->getPrestador();




                    return view('backend.pagamento.index', compact('dados','data_ini','data_fim','prestadores','prestador','data','status','grupos'));


            } */


        }else{
            $data_ini = date('Y-m-01');
            $data_fim = date('Y-m-d');
            $data = 'DT_ATENDIMENTO';
            $prestador = '%%';
            $status = '%%';
            $tipo_prestador =  $request->tipo_prestador;


        };


        if($prestador == '%%'){
            $dados1 = Repasse::whereBetween($data, [$data_ini, $data_fim])->get();
        }else{
            $dados1 = Repasse::whereBetween($data, [$data_ini, $data_fim])->where($tipo_prestador,$prestador)->get();
        }





        //filtrar os dados conforme o status
         if($status == '%%'){
             $dados = $dados1;
         }else{
            $dados = $dados1->where('status',  $this->abrev($status));
         }





         //obter os valores de cada status
          $grupos = $dados->groupBy('status');
          foreach($grupos as $key => $grupo){
              $grupos[$key] = $grupo->sum('pago');
          }




        //$prestadores = '';
        $prestadores = $this->getPrestador();


        return view('backend.pagamento.index', compact('dados','data_ini','data_fim','prestadores','prestador','data','status','grupos'));
    }

    public function relatorio(Request $request)
    {


        return view('backend.pagamento.relatorio');
    }

    public function faturamento2(Request $request)
    {


        return view('backend.pagamento.pagamento2');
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
        return redirect()->route('admin.pagamento.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\extrato  $extrato
     * @return \Illuminate\Http\Response
     */
    public function show($id)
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
        $dados = Repasse::where('chave',$id)->get();

        $historico = Historico::where('chave', $id)->get();



        return view('backend.pagamento.edit', compact('dados','historico'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\extrato  $extrato
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\extrato  $extrato
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function getPrestador(){

        // $dados = Prestador::all();
        $dados = Pagamento::getPrestador();



        return $dados;


    }

    public function sendemail(Request $request){

        $emails = explode(',' ,$request->email);
        $dados = $request->all();

        Mail::to($emails)->send(new Planilha($dados));

        //EnviarEmail::dispatch($emails, $dados);



    }

    public function getEmails(Request $request){


        // $dados = User::select('first_name','last_name','email')->get();
        $dados = Pagamento::getPrestador();



        return response()->json($dados);



    }


    public function abrev($status){


        switch ($status) {
            case 'Aguardando':
                return 'AG';
                break;
            case 'Pendente':
                return 'PE';
                break;
            case 'Comprometido':
                return 'NG';
                break;
            case 'Quitado':
                return 'QT';
                break;

            default:
                return 'NG';
                break;
        }



    }


}
