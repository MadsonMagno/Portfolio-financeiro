@extends('backend.layouts.app')

@section('content')


<div class="row">
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">

                <h5>Total de Cirurgias</h5>
            </div>
            <div class="ibox-content">
            <h1 class="no-margins">{{$qtd_atend->count() ?? ''}}</h1>

                <small>Total Cirurgias</small>
            </div>
        </div>
    </div>


    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">

                <h5>Cirurgias Trabalhadas</h5>
            </div>
            <div class="ibox-content">
            <h1 class="no-margins"> {{  $qtd_trab ?? 0 }}</h1>

                <small>Total Pendente</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">

                <h5>Cirurgias Concluídas</h5>
            </div>
            <div class="ibox-content">
                <h1 class="no-margins"> {{$qtd_concl ?? 0}}</h1>

                <small>Total a Concluídas</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">

                <h5>Cirurgias Pendentes</h5>
            </div>
            <div class="ibox-content">
            <h1 class="no-margins">{{$qtd_pend ?? 0}}</h1>

                <small>Total Pendentes</small>
            </div>
        </div>
    </div>

</div>



<div class="ibox">
    <div class="ibox-title">
        <div class="row">
            <div class="col-sm-8">
                <h4 class="card-title mb-0">
                    <div id="tableActions"></div>
                </h4>
            </div><!--col-->

            <form action="{{route('admin.faturamento.index')}}" method="GET">
                @csrf

            <div class="col-sm-4">
                <div class="pull-right" id="tableActions">

                    <div class="row">
                        <div class="col-md-8">
                        <input class="form-control" type="date" name="data" value="{{$data}}">
                        </div>
                        <div class="col-md-4">
                            <input class="btn btn-sm btn-primary" type="submit" value="Filtrar">
                        </div>
                    </div>


                </div>
            </div>


            </form>




        </div><!--col-->
    </div><!--row-->



    <div class="ibox-content">

    <table id="cirurgias_table" class="table table-sm table-striped table-bordered table-sm table-hover display  nowrap" style="width:100%; margin-bottom: 0px;">
        <thead>
        <tr>


            <th></th>

            <th>Atend</th>
            <th>Proced</th>
            <th>Cirurgia</th>
            <th>Convênio</th>
            <th>Paciente</th>

            <th>Ati Med</th>
            <th>Prestador</th>
            <th>Cod Prest</th>
            {{-- <th>Ati Med</th> --}}
            <th>Data</th>
            <th>Status</th>
            {{-- <th>Tipo</th> --}}




        </tr>
        </thead>
        <tbody>
            @foreach($dados as $dado)
            <tr>



                <td>

                    @if($dado['LANCAMENTO'])
                        <a href="{{route('admin.faturamento.edit', $dado['CHAVE'])}}" title="Acessar"  class="btn btn-xs btn-default"> <i class="fa fa-edit"></i> </a>
                    @endif
                </td>


                <td>{{$dado['CD_ATENDIMENTO']}}</td>
                <td>{{$dado['CD_PRO_FAT']}}</td>
                <td>{{$dado['DS_CIRURGIA']}}</td>
                <td>{{$dado['NM_CONVENIO']}}</td>
                <td>{{$dado['NM_PACIENTE']}}</td>

                <td>{{$dado['DS_ATI_MED']}}</td>
                <td>{{$dado['NM_PRESTADOR']}}</td>
                <td>{{$dado['CD_PRESTADOR']}}</td>
                {{-- <td>{{$dado['DS_ATI_MED']}}</td> --}}
                <td>{{$dado['DT_REALIZACAO']}}</td>
                <td>{{$dado['status']}}</td>
                {{-- <td>{{$dado['TP_CIRURGIA']}}</td> --}}

            </tr>
            @endforeach
        </tbody>

    </table>



    </div>

</div>

<repasse-fat
myurl="{{url()->current()}}"
></repasse-fat>


@endsection

@section('after-script')


    <!-- Data picker -->
   <script src="{{url('')}}/inspinia/js/plugins/datapicker/bootstrap-datepicker.js"></script>

    <script>



        $(document).ready(function() {



            var table =   $('#cirurgias_table').DataTable( {
                orderCellsTop: true,
                "scrollX": true,
                fixedHeader: true,

                destroy: true,
                columnDefs: [
                    {
                        targets: 0,
                        className: 'noVis'
                    }
                ],
                order: [[4, 'asc']],
                rowGroup: {
                    // Group by office
                    startRender: null,
                    endRender: function ( rows, group ) {


                            return 'Total Conta : '+group;
                        },
                        dataSrc: 1
                },
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"
                },
                dom: '<f<t>ilp>',
                // dom: '<"html5buttons"B>lfgtip',
                select: true,
                fixedColumns:   {
                    leftColumns: 1,
                    rightColumns: 1
                }

            });


                new $.fn.dataTable.Buttons( table, {
                buttons: [



                        {
                            text: '<i class="fa fa-check-square"></i>',
                            titleAttr: 'Marcar/Desmarcar Todos',
                            action: function (e, dt, node, config) {

                                var sel = dt.rows({ selected: true }).count();

                                if(sel){
                                    table.rows().deselect();

                                }else{

                                    dt.rows({ search:'applied' }).select();
                                    // table.rows().select();
                                }


                            }
                        },

                        {
                            text: '<i class="fa fa-group"></i>',
                            titleAttr: 'Agrupar por Médico',
                            action: function () {

                                if(table.rowGroup().enabled()){
                                    table.rowGroup().disable().draw() ;
                                }else{

                                    table.rowGroup().enable().draw() ;
                                }




                            }
                        },
                        {
                            extend: 'colvis',
                            text: '<i class="fa fa-columns"></i>',
                            titleAttr: 'Selecionar Colunas',
                            columns: ':gt(2)'

                        },

                        {

                            text: '<i class="fa fa-table"></i>',
                            titleAttr: 'Alteração em Massa',
                            action: function (e, dt, node, config) {

                                var chaves = '';
                                var valores = '';
                                var dados = dt.rows({ selected: true }).data();
                                var lin = "{{route('admin.faturamento.index')}}"

                                if(dados.count() == 0){
                                    alert('É necessário selecionar pelo menos um registro para poder fazer a alteração!')
                                }else{



                                    $.each(dados, function( index, value ) {

                                    chave = value[0].replace('<a href="' + lin + '/','').replace('/edit" title="Acessar" class="btn btn-xs btn-default"><i class="fa fa-edit"></i></a>','')
                                    valor = 0

                                    chaves +=  chave + "|"
                                    valores += valor + "|"



                                    });

                                    document.getElementById('chave').value = chaves;
                                    document.getElementById('valores').value = valores;

                                    $('#exampleModal').modal('show');

                                };



                            }


                        },
                        {
                            extend: 'collection',
                            text: 'Exportar',
                            buttons: [
                                {extend: 'copy',text: '<i class="fa fa-files-o"></i> Copiar',titleAttr: 'Copy'},
                                {extend: 'csv',text: '<i class="fa fa-file-text-o"></i> CSV', titleAttr: 'CSV'},
                                {extend: 'excel',
                                    title: 'Relação de Cirurgias',
                                    text: '<i class="fa fa-file-excel-o"></i> Excel',
                                    titleAttr: 'Excel',
                                    exportOptions : {
                                        modifier : {
                                            // DataTables core
                                            order : 'index', // 'current', 'applied',
                                            //'index', 'original'
                                            page : 'all', // 'all', 'current'
                                            search : 'none' // 'none', 'applied', 'removed'
                                        },
                                        columns: [ 1,2, 3, 4, 5, 6, 7, 8, 9, 10,11 ]
                                    }
                                },
                                {extend: 'pdf', title: 'Relação de Cirurgias', text: '<i class="fa fa-file-pdf-o"></i> PDF',titleAttr: 'PDF', orientation: 'landscape', pageSize: 'LEGAL',exportOptions: {columns: [ 3,4,5,6,8,9,10,11,12,14,16 ]}},
                                {extend: 'print',
                                text: '<i class="fa fa-print"></i> Imprimir',titleAttr: 'Imprimir',
                                customize: function (win){
                                        $(win.document.body).addClass('white-bg');
                                        $(win.document.body).css('font-size', '10px');

                                        $(win.document.body).find('table')
                                                .addClass('compact')
                                                .css('font-size', 'inherit');
                                    }
                                },
                            ],
                            dropup: true
                        }




                    ]
            });




            table.buttons().container().appendTo('#tableActions');





            });



    </script>
@endsection
