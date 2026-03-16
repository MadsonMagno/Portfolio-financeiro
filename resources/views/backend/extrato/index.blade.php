@extends('backend.layouts.app')


@section('content')



    <form method="POST" action="{{route('admin.extrato')}}" >
        @csrf
        <div class="ibox-content m-b-sm border-bottom">

            <div class="row">

                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="col-form-label" for="date_added">Data Inicial</label>
                        <div class="input-group date">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input  type="date" name="data_ini" class="form-control" value="{{$data_ini}}">
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="col-form-label" for="date_modified">Data Final</label>
                        <div class="input-group date">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input  type="date" name="data_fim" class="form-control" value="{{$data_fim}}">
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">

                        <br>
                        <input type="submit"  value="Filtrar" class="btn btn-block btn-primary">

                </div>
            </div>

        </div>

        </form>


<div class="row">

    <div class="col-lg-6" onclick="filtrar('Recebido');" style="cursor: pointer">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                {{-- <a href="{{route('admin.extrato.recebido', ['status' => 'recebido'])}}" class="label label-info pull-right">Detalhar</a> --}}
                <h5>Recebido</h5>
            </div>
            <div class="ibox-content">
            <h1 class="no-margins">R$ {{  number_format($total['recebido'],2,',','.') ?? '' }}</h1>
                {{-- <div class="stat-percent font-bold text-info">20% <i class="fa fa-level-up"></i></div> --}}
                <small>Total Recebido</small>
            </div>
        </div>
    </div>
    <div class="col-lg-6" onclick="filtrar('A Receber');" style="cursor: pointer">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                {{-- <a href="{{route('admin.extrato.receber', ['status' => 'receber'])}}" class="label label-info pull-right">Detalhar</a> --}}
                <h5>A Receber</h5>
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">R$ {{  number_format($total['receber'],2,',','.') ?? '' }}</h1>
                {{-- <div class="stat-percent font-bold text-success">98% <i class="fa fa-bolt"></i></div> --}}
                <small>Total a Receber</small>
            </div>
        </div>
    </div>

</div>



<div class="ibox">
    <div class="ibox-title">
        <div class="row">
            <div class="col-sm-5">
                <h4 class="card-title mb-0">
                    Extrato de Pagamentos
                </h4>
            </div><!--col-->

            <div class="col-sm-7">

            </div><!--col-->
        </div><!--row-->
    </div>


    <div class="ibox-content">

        <div class="row">
            <div class="col-md-12">
                <table id="prestador_table" class="table table-striped table-bordered table-hover display responsive nowrap" style="width:100%">
                    <thead>
                    <tr>

                        <th></th>
                        <th></th>
                        <th>Status</th>

                        {{-- <th>Vlr Honorário</th> --}}
                        <th>Vlr Repasse</th>

                        <th>Paciente</th>
                        <th>Dt Atend</th>
                        <th>Convênio</th>
                        <th>Qtd</th>
                        <th>Procedimento</th>
                        <th>Ati Med</th>
                        <th>Cod Proced</th>
                        <th>Atend</th>

                        <th>Cod Repasse</th>


                        {{-- <th>Valor</th>
                        <th>PACIENTE</th>
                        <th>DATA ATENDIMENTO</th>
                        <th>PROCEDIMENTO</th>

                        <th>DATA REPASSE</th>
                        <th>VLR REPASSE</th>
                        <th>QUANTIDADE</th>
                        <th>ATENDIMENTO</th>
                        <th>CONVENIO</th> --}}




                    </tr>
                    </thead>
                    <tbody>
                        @foreach($dados as $dado)

                            @if($dado['status'] != 'NG')

                            <tr>


                                <td> </td>
                                <td>
                                    <a href="{{route('admin.extrato.edit', $dado['chave'])}}" title="Acessar" class="btn btn-xs btn-default"><i class="fa fa-edit"></i> </button></button>
                                </td>
                                <td>

                                    <?php

                                        if($dado['status'] == 'QT') { $stt = 'Recebido'; }else if($dado['status'] == 'NG'){ $stt = 'Em Processamento'; }else{ $stt = 'A Receber';};
                                    ?>

                                    <span class="label label-{{$dado['label']}}"> {{ $stt }}</span>
                                </td>

                                {{-- <td style="text-align: right">{{ number_format($dado['REPASSE'],2,',','.')}}</td> --}}
                                <td style="text-align: right">{{ number_format($dado['pago'],2,',','.')}}</td>


                                <td>{{$dado['PACIENTE']}}</td>
                                <td>{{$dado['DT_ATENDIMENTO']}}</td>
                                <td>{{$dado['CONVENIO']}}</td>
                                <td>{{$dado['QT_LANCAMENTO']}}</td>
                                <td>{{$dado['PROCEDIMENTO']}}</td>
                                <td>{{$dado['DS_ATI_MED']}}</td>
                                <td>{{$dado['CD_PRO_FAT']}}</td>
                                <td  style="text-align: right">{{$dado['CD_ATENDIMENTO']}}</td>

                                {{-- <td>{{$dado['DATA_REPASSE']}}</td> --}}
                                <td>{{$dado['CD_REPASSE']}}</td>

                                {{-- <td>{{ number_format($dado['pago'],2,',','.')}}</td>
                                <td>{{$dado['PACIENTE']}}</td>
                                <td>{{$dado['DT_ATENDIMENTO']}}</td>
                                <td>{{$dado['PROCEDIMENTO']}}</td>

                                <td>{{$dado['DATA_REPASSE']}}</td>
                                <td>{{$dado['REPASSE']}}</td>
                                <td>{{$dado['QT_LANCAMENTO']}}</td>
                                <td>{{$dado['CD_ATENDIMENTO']}}</td>
                                <td>{{$dado['CONVENIO']}}</td> --}}


                            </tr>

                            @endif
                        @endforeach
                    </tbody>
                </table>

                <div class="col-md-12">

                    {{-- Legenda: <br>

                    <span style="margin-top: 3px" class="label label-default">NG</span> = Não Gerado <br>
                    <span style="margin-top: 3px" class="label label-danger">PE</span> = Pendente <br>
                    <span style="margin-top: 3px" class="label label-success">AG</span> = Aguardando <br>
                    <span style="margin-top: 3px" class="label label-warning">CO</span> = Comprometido <br>
                    <span style="margin-top: 3px" class="label label-info">QT</span> = Quitado <br> --}}

                </div><!--col-->

            </div>
        </div>

    </div><!--card-body-->
</div><!--card-->




@endsection

@section('after-script')
    <script>

function filtrar(status){

        var table = $('#prestador_table').DataTable();


            table
                .columns( 2 )
                .search(status)
                .draw();

        }
    </script>


@endsection
