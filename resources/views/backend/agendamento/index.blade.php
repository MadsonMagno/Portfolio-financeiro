@extends('backend.layouts.app')

@section('content')

<div class="row">
    <div class="col-md-4">
      <div class="row">
          <div class="col-md-4"></div> <!-- this column empty -->
          <div class="col-md-4 cell">
            <div class="widget style1" style="background-color: grey;" onclick="filtrar('PA');">
                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                    <p style="color: white">Pré Agendado</p> <span class="label label-danger">{{$agendamentos[0]['PA']}}</span>
                </a>
            </div>
         </div>
          <div class="col-md-4 cell">
            <div class="widget style1 lazur-bg" onclick="filtrar('RE');">
                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                    <p style="color: white">Em Revisão</p> <span class="label label-danger">{{$agendamentos[0]['RE']}}</span>
                </a>
                </div>

        </div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="row">
          <div class="col-md-2 cell">
            <div class="widget style1 bg-danger"  onclick="filtrar('CO');">
                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                    <p style="color: white">Solicitado Cotação</p> <span class="label label-danger">{{$agendamentos[0]['CO']}}</span>
                </a>
                </div>

        </div>
          <div class="col-md-2 cell">
            <div class="widget style1 bg-warning"  onclick="filtrar('AC');">
                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                    <p style="color: white">Aguardando Cotação</p> <span class="label label-danger">{{$agendamentos[0]['AC']}}</span>
                </a>
                </div>

        </div>
          <div class="col-md-2 cell">
            <div class="widget style1 bg-info"  onclick="filtrar('SG');">
                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                    <p style="color: white">Solicitado Guia</p> <span class="label label-danger">{{$agendamentos[0]['SG']}}</span>
                </a>

            </div>
        </div>
          <div class="col-md-2 cell">
            <div class="widget style1 bg-success"  onclick="filtrar('RA');">
                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                    <p style="color: white">Aguardando Guia</p> <span class="label label-danger">{{$agendamentos[0]['RA']}}</span>
                </a>

            </div>
        </div>
          <div class="col-md-2 cell">
            <div class="widget style1 bg-primary"  onclick="filtrar('CP');">
                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                    <p style="color: white">Cirurgia Confirmada</p> <span class="label label-danger">{{$agendamentos[0]['CP']}}</span>
                </a>
                </div>

        </div>
          <div class="col-md-2"></div> <!-- this column empty -->
      </div>
    </div>
</div>

<hr>


<div class="ibox">
    {{-- <div class="ibox-title">
        <div class="row">
            <div class="col-sm-5">
                <h4 class="card-title mb-0">
                    Detalhamento
                </h4>
            </div><!--col-->

            <div class="col-sm-7">

            </div><!--col-->
        </div><!--row-->
    </div> --}}


    <div class="ibox-content">

        <div class="row">
            <div class="col-md-12">
                <table id="example99" class="table table-striped table-bordered table-hover display responsive nowrap" style="width:100%">
                    <thead>
                    <tr>



                        <th>Prev.Cirurgia</th>
                        <th>Opção</th>
                        {{-- <th>Prev.Interna</th> --}}

                        <th>Paciente</th>
                        <th>Convênio</th>
                        <th>Aviso</th>
                        <th>Dt. Aviso</th>
                        <th>Cirurgia Principal</th>
                        <th>Status</th>


                    </tr>
                    </thead>
                    <tbody>

                        @foreach($lista as $list)
                            <tr>

                            <td>{{$list['DT_PREV_CIRURGIA']}}</td>
                            <td><button class="btn btn-primary btn-xs" onclick="getHistorico({{$list['CD_AVISO_CIRURGIA']}})">Histórico</button> </td>
                            {{-- <td>{{$list['DT_PREV_INTER']}}</td> --}}

                            <td>{{$list['NM_PACIENTE']}}</td>
                            <td>{{$list['NM_CONVENIO']}}</td>
                            <td>{{$list['CD_AVISO_CIRURGIA']}}</td>
                            <td>{{$list['DT_AVISO_CIRURGIA']}}</td>
                            <td> <a href="#" title="{{$list['DS_CIRURGIA']}}">{{ substr($list['DS_CIRURGIA'], 0,25)}}</a> </td>
                            <td>{{$list['TP_PROCESSO']}}</td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>



    </div><!--card-body-->
</div><!--card-->

<div class="row">
    <div class="col-md-12">
        <div class="ibox-content" id="ibox-content">

            <div id="vertical-timeline" class="vertical-container dark-timeline">


                {{-- <div class="vertical-timeline-block">
                    <div class="vertical-timeline-icon blue-bg">
                        <i class="fa fa-file-text"></i>
                    </div>

                    <div class="vertical-timeline-content">
                        <h2>Send documents to Mike</h2>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since.</p>

                        <span class="vertical-date">
                            Today <br>
                            <small>Dec 24</small>
                        </span>
                    </div>
                </div> --}}



            </div>

        </div>
    </div>
</div>

@endsection


@section('after-script')
    <script>




        $(document).ready(function() {


                var table = $('#example99').DataTable({
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"
                    },
                    dom: 'B<f<t>ilp>',
                    // dom: '<"html5buttons"B>lfgtip',
                    buttons: [
                        'copyHtml5',
                        'excelHtml5',
                        'csvHtml5',
                        'pdfHtml5'
                    ],
                    "columnDefs": [
                        {
                            "targets": [ 7 ],
                            "visible": false
                        }
                    ]
                })

        });



        function filtrar(status){

            var table = $('#example99').DataTable();


                table
                    .columns( 7 )
                    .search(status)
                    .draw();

        }

        function getHistorico(aviso){

            $.ajax({
            url: "{{route('admin.getHistorico')}}",
            type: "GET",
            data: "aviso=" + aviso + "&_token=" + "{{csrf_token()}}",


            }).done(function(resposta) {
                console.log(resposta);

                var timeline = document.getElementById('vertical-timeline')
                var block = '';

                for (i = 0; i < resposta.length; i++) {
                    block += '<div class="vertical-timeline-block"><div class="vertical-timeline-icon blue-bg"><i class="fa fa-file-text"></i></div><div class="vertical-timeline-content"><h2>' + resposta[i].DS_ASSUNTO + '</h2><p>' + resposta[i].DS_CONTATO + '</p><span class="vertical-date"><small>' + resposta[i].DT_CONTATO + '</small></span></div></div>'
                }



                timeline.innerHTML = block


            }).fail(function(jqXHR, textStatus ) {
                console.log("Request failed: " + textStatus);

            }).always(function() {
                console.log("completou");
            });

        }


    </script>

@endsection
