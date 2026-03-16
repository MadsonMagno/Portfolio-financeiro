<?php

namespace App\Jobs;

use App\Models\Atualiza;
use App\Models\Auth\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\extrato;
use App\Models\Repasse;
use Illuminate\Support\Facades\Auth;
use DateTime;
use DB;
use Storage;
use Illuminate\Support\Facades\Log;

class ConsultarOracle implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 999999999;


    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
        //$this->user = $user;
        //$this->atualiza = $atualiza;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        // $user = User::find(1);

        // $dbatualiza = Atualiza::create([
        //     'user_id' => $user->id,
        //     'hora_inicio' => date('Y-m-d H:i:s'),
        //     'processo' => 'Atualização Tabela Repasse',
        //     'status' => 'Em Andamento'
        // ]);


        log::info('limpar a tabela');
        DB::table('repasses')->where('id','>',0)->delete();


        log::info('obtem os dados da view do mv');
        $repasse = extrato::getRepasse();

        // $this->atualiza->total_registros = Count($repasse);
        // $this->atualiza->save();

        log::info('prepara os dados para serem inseridos na tabela');
        foreach($repasse as $key => $repasse){

            $valor = 0;

            if($repasse['VL_FATURADO_INT'] > 0){
                $valor = str_replace(',','.',$repasse['VL_FATURADO_INT']);
            }

            $data = [
                  'chave' => $repasse['CHAVE'],
                  'CD_REPASSE' => $repasse['CD_REPASSE'],
                  'CD_ATENDIMENTO' => $repasse['CD_ATENDIMENTO'],
                  'PACIENTE' => utf8_encode($repasse['PACIENTE']),
                  'CD_PRO_FAT' => $repasse['CD_PRO_FAT'],
                  'CD_LANCAMENTO' => $repasse['CD_LANCAMENTO'],
                  'PROCEDIMENTO' => utf8_encode($repasse['PROCEDIMENTO']),
                  'DT_ATENDIMENTO' => DateTime::createFromFormat('d/m/Y',  $repasse['DT_ATENDIMENTO']),
                  'DT_LANCAMENTO' => DateTime::createFromFormat('d/m/Y',  $repasse['DT_LANCAMENTO']),
                  'HR_LANCAMENTO' => $repasse['HR_LANCAMENTO'],
                  'REPASSE' =>  str_replace(',','.', $repasse['REPASSE']),
                  'QT_LANCAMENTO' => $repasse['QT_LANCAMENTO'],
                  'VL_FATURADO_INT' => $valor,
                  'CD_REMESSA' => $repasse['CD_REMESSA'],
                  'CD_CONVENIO' =>  $repasse['CD_CONVENIO'],
                  'CONVENIO' =>  utf8_encode($repasse['CONVENIO']),
                  'CD_PRESTADOR' =>   $repasse['CD_PRESTADOR'],
                  'PRESTADOR' =>    utf8_encode($repasse['PRESTADOR']),
                  'CD_ATI_MED' =>    $repasse['CD_ATI_MED'],
                  'DS_ATI_MED' =>    $repasse['DS_ATI_MED'],
                  'CD_PRESTADOR_REPASSE' =>    $repasse['CD_PRESTADOR_REPASSE'],
                  'NM_PRESTADOR' =>   utf8_encode($repasse['NM_PRESTADOR']),
                  'CD_REG_FAT' =>    $repasse['CD_REG_FAT'],
                  'ABERTURA' =>    $repasse['ABERTURA'],
                  'FECHAMENTO' =>   $repasse['FECHAMENTO'],
                  'COMPETENCIA' =>    $repasse['COMPETENCIA'],
                  'DATA_REPASSE' =>   DateTime::createFromFormat('d/m/Y',  $repasse['DATA_REPASSE']),
                  'DS_REPASSE' =>   utf8_encode($repasse['DS_REPASSE']),
                  'VL_PERCENTUAL_PAGO' =>    $repasse['VL_PERCENTUAL_PAGO']

            ];


            //ConsultarOracle::dispatch($data);

            Repasse::insert($data);

        }


        log::info('atualização concluída');
        // $this->atualiza->status = 'Concluído';
        // $this->atualiza->hora_fim = date('Y-m-d H:i:s');
        // $this->atualiza->save();
        //Repasse::insert($this->dados);


        /*DB::table('jobs')->insert([

            'queue' => 'default',
            'payload' => '{"displayName":"App\\Jobs\\ConsultarOracle","job":"Illuminate\\Queue\\CallQueuedHandler@call","maxTries":null,"delay":null,"timeout":999999999,"timeoutAt":null,"data":{"commandName":"App\\Jobs\\ConsultarOracle","command":"O:24:\"App\\Jobs\\ConsultarOracle\":9:{s:7:\"timeout\";i:999999999;s:6:\"\u0000*\u0000job\";N;s:10:\"connection\";N;s:5:\"queue\";N;s:15:\"chainConnection\";N;s:10:\"chainQueue\";N;s:5:\"delay\";N;s:10:\"middleware\";a:0:{}s:7:\"chained\";a:0:{}}"}}',
            'attempts' => 0,
            'available_at' => 1645010806,
            'created_at' => 1645010806,

        ]);*/


    }
}
