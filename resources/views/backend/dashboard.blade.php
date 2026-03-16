@extends('backend.layouts.app')

@section('title', app_name() . ' | ' . __('strings.backend.dashboard.title'))

@section('content')

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if(Auth::user()->id == 18 or Auth::user()->id == 1 or Auth::user()->id == 2932)

        <div class="row">

            <iframe height="1000" width="100%" style="border: 0" src="http://indicadores.hospitaldaher.com.br:80/#/public/dashboard/MTAuMC4xLjE2/211/%7Bf8635b30-67f5-4441-9d0c-c8a52b3069b0%7D/DF0E09D6-F25A-15A8-1556-3DF9827F48FA-A8D">

            </iframe>


        </div>

    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="card">

                <div class="card-body">
                    <article class="dash_view_announcement" style="text-align: left">
                        <h1><strong>#portal medico</strong></h1>
                        <p>Prezado Médico(a),<br><br>

                            Seja muito bem-vindo(a) ao nosso Portal Médico, o mais novo Canal de Transparência do Hospital Daher.<br>
                            Aqui você encontrará:<br><br>

                            - Suas informações financeiras;<br>
                            - Status dos agendamentos;<br>
                            - Sua agenda cirúrgica.</p>

                    </article>
                </div><!--card-body-->
            </div><!--card-->
        </div><!--col-->


        {{-- <div class="col-md-6">
            <h2 class="text-success"><i class="fa fa-exclamation"></i>  Tem alguma Sugestão?</h2>

        <form method="post" action="{{route('admin.sugestao')}}">
                @csrf
                <div class="form-group">

                    <textarea rows="8" name="mensagem"  class="form-control"></textarea>
                </div>
                <input type="submit" class="btn btn-success" value="enviar">
            </form>




        </div> --}}


    </div><!--row-->
@endsection
