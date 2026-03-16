<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendSugestao extends Mailable
{
    use Queueable, SerializesModels;


    public $mensagem;
    public $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mensagem, $user)
    {
        //
        $this->mensagem = $mensagem;
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // return $this->markdown('emails.sugestao-markdown');

        return $this->from('projetos@hospitaldaher.com.br')
        ->markdown('emails.sugestao-markdown')
        ->subject('Sugestão Enviada pelo Portal Médico!')
        ->with([
            'user'     => $this->user,
            'mensagem'     => $this->mensagem,
        ]);

    }
}
