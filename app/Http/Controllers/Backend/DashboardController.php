<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Mail\SendSugestao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

/**
 * Class DashboardController.
 */
class DashboardController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
    public function index()
    {


         return view('backend.dashboard');

    }

    public function sugestao(Request $request){


        $mensagem = $request->mensagem;
        $user = Auth::user();

        Mail::to('projetos@hospitaldaher.com.br')->send(new SendSugestao($mensagem, $user));

        return redirect()->route('admin.dashboard')->with('status', 'Obrigado pela sua contribuição!');

    }






}
