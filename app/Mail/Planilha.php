<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class Planilha extends Mailable
{
    use Queueable, SerializesModels;

    public $detalhes;


    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($detalhes)
    {
        //
        $this->detalhes = $detalhes;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        $dados = $this->detalhes;


        $pdf = PDF::loadView('emails.formatada', ['dados' => $dados])->setPaper('a4', 'landscape');

        return $this->markdown('emails.planilha')
            ->attachData($pdf->output(), 'tabela.pdf')
            ->with('detalhes', $this->detalhes);

    }
}
