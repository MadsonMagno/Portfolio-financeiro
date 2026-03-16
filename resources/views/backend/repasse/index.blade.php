@extends('backend.layouts.app')


@section('content')

    <div class="card">
        <div class="card-header">

        </div>
        <div class="card-body">
            <p>
                <div class="alert alert-danger">

                    <h3><i class="fa fa-exclamation"></i> A Atualização do banco de dados é um processo que precisa ser executado em background, devido ao tempo de execução. Após clicar no botão para atualizar, acompanhe o status abaixo:</h3>
                </div>

            </p>





            <a href="{{route('admin.atualiza')}}" class="btn btn-primary"><i class="fa fa-database"></i>  ATUALIZAR</a>
        </div>

        <br>

        <div class="progress">
            <div id="progress" class="progress-bar progress-bar-striped progress-bar-primary" style="width: 100%" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
        </div>

        <hr>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Inicio</th>
                    <th>Fim</th>
                    <th>Processo</th>
                    <th>Usuário</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>

                @foreach($atualiza as $dados)
                <tr>
                    <td>{{ date('d/m/y H:i:s', strtotime($dados->hora_inicio))}}</td>
                    <td>{{$dados->hora_fim}}</td>
                    <td>{{$dados->processo}}</td>
                    <td>{{$dados->usuario->first_name}}</td>
                    <td>{{$dados->status}}</td>

                </tr>
                @endforeach
            </tbody>
        </table>

    </div>



@endsection

@section('after-script')
    <script>




            // var myTimer = setInterval(function(){

            //     $.ajax({
            //         url : "{{route('admin.getProgress')}}",
            //         type : 'get'

            //     })
            //     .done(function(response){
            //         var progress = document.getElementById('progress');
            //         progress.style.width = response + "%";
            //         if(response = 100){
            //             clearInterval(myTimer);
            //         }
            //     })
            //     .fail(function(jqXHR, textStatus, msg){
            //         alert(msg);
            //         clearInterval(myTimer);
            //     });





            // },5000)





    </script>
@endsection
