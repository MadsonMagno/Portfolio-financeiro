@extends('backend.layouts.app')

@section('subheader')
    <div class="row wrapper border-bottom  page-heading">
        <div class="col-md-12">
            <div class="row" style="padding-left: 20px;padding-right: 20px; padding-top: 20px">
                <div class="col-md-5">



                        <div class="">
                            <div>
                                <h2 class="no-margins">
                                    {{$dados[0]['PACIENTE']}}
                                </h2>
                                <h4>DR. {{$dados[0]['PRESTADOR']}}</h4>
                                <small>
                                    {{$dados[0]['CD_PRO_FAT']}} - {{$dados[0]['PROCEDIMENTO']}}

                                </small>
                            </div>
                        </div>

                </div>
                <div class="col-md-5">
                    <table class="table small m-b-xs">
                        <tbody>
                        <tr>
                            <td>
                                <strong>Atendimento:</strong> {{$dados[0]['CD_ATENDIMENTO']}}
                            </td>
                            <td>
                                <strong>Dt Atendimento:</strong> {{$dados[0]['DT_ATENDIMENTO']}}
                            </td>

                        </tr>
                        <tr>
                            <td>
                                <strong>Conta:</strong> {{$dados[0]['CD_REG_FAT']}}
                            </td>
                            <td>
                                <strong>Dt Lancaçmento:</strong> {{$dados[0]['DT_LANCAMENTO']}}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Repasse:</strong> {{$dados[0]['CD_REPASSE']}}
                            </td>
                            <td>
                                <strong>Dt Repasse:</strong> {{$dados[0]['DATA_REPASSE']}}
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-2">
                    <strong>Valor do Repasse</strong>
                    <h2 class="no-margins">R$ {{$dados[0]['REPASSE']}}</h2><br>
                    <strong>Valor Pago</strong>
                    @if(count($historico))
                        <h2 class="no-margins">R$ {{ $historico[count($historico)-1]->valor_pago }}</h2>
                    @endif


                </div>


            </div>
        </div>
    </div>

@endsection

@section('content')



<form method="POST" action="{{route('admin.historico.store')}}">
    @csrf
<input type="hidden" value="{{request()->route()->parameters['id']}}" name="chave">

<input type="hidden" value="{{$dados[0]['CD_PRESTADOR']}}" name="cd_prestador">



<div class="row">

    <div class="col-md-12" style="margin-left:20px; margin-bottom:20px">
        <a href="{{route('admin.extrato')}}" class="btn btn-primary">Voltar</a>
    </div>


    <div class="col-md-12">
        <div class="wrapper wrapper-content animated fadeInUp" style="padding-top:0px">
            <div class="ibox">
                <div class="ibox-content">

                    {{-- <a href="{{route('admin.repasse.index')}}" class="btn btn-primary">Voltar</a> --}}
                    <div class="">
                        <div class="alert alert-{{$dados[0]['label']}}" align="center" style="text-align:center;">
                           <h3> STATUS =  <strong>{{$dados[0]['status']}}</strong>. </h3>
                        </div>

                    </div>

                    <div class="row m-t-sm">
                        <div class="col-lg-12">
                        <div class="panel blank-panel">
                        <div class="panel-heading">
                            <div class="panel-options">
                                <ul class="nav nav-tabs">

                                    <li class="active"><a href="#tab-2" data-toggle="tab">Histórico</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="panel-body">



                        <div class="tab-content">

                        <div class="tab-pane active" id="tab-2">

                            <div class="table-responsive">

                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Usuário</th>
                                    <th>Status</th>

                                    <th>Comentário</th>
                                </tr>
                                </thead>
                                <tbody>


                                @forelse($historico as $hist)
                                    @if($hist->status == 'Quitado')
                                    <tr>
                                        <td>
                                        {{ date('d/m/y', strtotime($hist->created_at)) }}
                                        </td>
                                        <td>
                                        {{$hist->usuario->first_name}}
                                        </td>
                                        <td>
                                        <span class="label label-{{$hist->label}}"><i class="fa fa-check"></i>{{$hist->status}}</span>
                                        </td>
                                        <td width="70%">
                                        <p class="small">
                                            {{$hist->comentario}}
                                        </p>
                                        </td>

                                    </tr>
                                    @endif

                                @empty

                                @endforelse


                                </tbody>
                            </table>

                            </div>

                        </div>
                        </div>

                        </div>

                        </div>
                        </div>
                    </div>



                </div>
            </div>
        </div>
    </div>

</div>

</form>

@endsection
