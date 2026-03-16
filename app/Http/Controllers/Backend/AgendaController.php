<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Hash;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    //
    public function agenda(){

        $agenda = Agenda::getAll();
        $events = [];


        foreach($agenda as $key => $event){
            $events[$key]['start'] = str_replace(' ','T',$event['PAR_HORA_INICIO']);
            $events[$key]['end'] = str_replace(' ','T',$event['PAR_HORA_FIM']) ;
            $events[$key]['id'] = $event['PAR_CD_ATENDIMENTO'];
            $events[$key]['title'] = $event['PAR_NM_TITULO'] . "\n". $event['EXT_02_CIRURGIA'];
            $events[$key]['description'] = $event['EXT_02_CIRURGIA'];
            $events[$key]['color'] = $event['PAR_CD_ATENDIMENTO'] ? '#1ab394' : '#23c6c8';
        }

        $events = json_encode($events);
        //dd($events);


        return view('backend.agenda.index', compact('events'));

    }

}
