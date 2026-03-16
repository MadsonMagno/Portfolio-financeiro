<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\Planilha;
use Mail;
use Illuminate\Support\Facades\Artisan;

class EnviarEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $dados;
    public $emails;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($emails, $dados)
    {
        //
        $this->dados = $dados;
        $this->emails = $emails;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //



        Mail::to($this->emails)->send(new Planilha($this->dados));
    }
}
