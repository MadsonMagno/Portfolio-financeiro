<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Jobs\AtualizaBanco;
use App\Jobs\ConsultarOracle;
use App\Models\Atualiza;
use App\Models\Repasse;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDO;

class RepasseController extends Controller
{
    //
    protected $guarded = ['id'];


    public function index(){

        $atualiza = Atualiza::all();

        return view('backend.repasse.index', compact('atualiza'));

    }

    public function getRepasse(Request $request){

        $repasse = Repasse::where('CD_REPASSE', $request->repasse)->get();

         foreach($repasse as $key => $repas){
             $repasse[$key]->status = '';
             $repasse[$key]->label = '';
             $repasse[$key]->dt_atendimento = '';
             $repasse[$key]->dt_repasse = '';
             $repasse[$key]->pago = '';
         }

        return response()->json($repasse);

    }




    public function atualiza(){

        $user = Auth::user();
        $atualiza = Atualiza::all();


         $dbatualiza = Atualiza::create([
             'user_id' => $user->id,
             'hora_inicio' => date('Y-m-d H:i:s'),
             'hora_fim' => date('Y-m-d H:i:s'),
             'processo' => 'Atualização Tabela Repasse',
             'status' => 'Concluído'
         ]);

        // ConsultarOracle::dispatch($user, $dbatualiza);
        ConsultarOracle::dispatch();


        return view('backend.repasse.index', compact('atualiza'));

    }

    public function getProgress(){

        $registros = Atualiza::orderBy('id', 'desc')->first()->total_registros;

        $reg_atual = count(DB::table('repasses')->get());

        $total = number_format((($reg_atual / $registros) * 100),0,',','.') ;

        return $total;

    }



}
