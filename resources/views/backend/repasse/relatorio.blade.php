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




            $(document).ready(function() {
                $('#example2').DataTable( {
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"
                    },
                    dom: '<"html5buttons"B>lfgtip',
                    buttons: [
                        { extend: 'copy'},
                        {extend: 'csv'},
                        {extend: 'excel', title: 'ExampleFile'},
                        {extend: 'pdf', title: 'ExampleFile'},

                        {extend: 'print',
                        customize: function (win){
                                $(win.document.body).addClass('white-bg');
                                $(win.document.body).css('font-size', '10px');

                                $(win.document.body).find('table')
                                        .addClass('compact')
                                        .css('font-size', 'inherit');
                        }
                        }
                    ]
                });
            });




    </script>
@endsection
