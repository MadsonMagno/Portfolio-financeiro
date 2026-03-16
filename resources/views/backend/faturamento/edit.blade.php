@extends('backend.layouts.app')

@section('subheader')
    <div class="row wrapper border-bottom  page-heading">
        <div class="col-md-12">
            <div class="row" style="padding-left: 20px;padding-right: 20px; padding-top: 20px">
                <div class="col-md-5">



                        <div class="">
                            <div>
                                <h2 class="no-margins">
                                    {{$dados[0]['NM_PACIENTE']}}
                                </h2>
                                <h4>DR. {{$dados[0]['NM_PRESTADOR']}}</h4>
                                <small>
                                    {{$dados[0]['CD_PRO_FAT']}} - {{$dados[0]['DS_CIRURGIA']}}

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
                                <strong>Dt Atendimento:</strong> {{$dados[0]['DT_REALIZACAO']}}
                            </td>

                        </tr>
                        <tr>
                            <td>
                                <strong>Conta:</strong> {{$dados[0]['CONTA']}}
                            </td>
                            <td>
                                <strong>Dt Lancaçmento:</strong> {{$dados[0]['DT_REALIZACAO']}}
                            </td>
                        </tr>

                        </tbody>
                    </table>
                </div>
                {{-- <div class="col-md-2">
                    <strong>Valor do Repasse</strong>
                    <h2 class="no-margins">R$ {{$dados[0]['REPASSE']}}</h2><br>
                    <strong>Valor Pago</strong>
                    @if(count($historico))
                        <h2 class="no-margins">R$ {{ $historico[count($historico)-1]->valor_pago }}</h2>
                    @endif


                </div> --}}


            </div>
        </div>
    </div>

@endsection

@section('content')



<form method="POST" action="{{route('admin.faturamento.store')}}">
    @csrf
<input type="hidden" value="{{$dados[0]['CHAVE']}}" name="chave">

<div class="row">
    <div class="col-md-12">
        <div class="wrapper wrapper-content animated fadeInUp" style="padding-top:0px">
            <div class="ibox">
                <div class="ibox-content">




                    <div class="row">
                        <div class="col-md-6">

                            <div class="form-group"  ><label>Status</label>

                                 <select class="form-control" name="status" required>
                                    <option value="">Selecione uma opção...</option>
                                     <option value="REPASSE GERADO">REPASSE GERADO</option>
                                     <option value="PROCESSO COM PENDÊNCIA  MÉDICA">PROCESSO COM PENDÊNCIA  MÉDICA</option>
                                     <option value="PROCESS AGUARDANDO AUTORIZAÇÃO DO CONVÊNIO" >PROCESS AGUARDANDO AUTORIZAÇÃO DO CONVÊNIO</option>
                                     <option value="PROCESSO CIR ELETIVA COM (CÓDIGO EXCEDENTE) AGUARDANDO AUTORIZAÇÃO"> PROCESSO CIR ELETIVA COM (CÓDIGO EXCEDENTE) AGUARDANDO AUTORIZAÇÃO</option>
                                     <option value="PROCESSO CIR DE URGÊNCIA(FOI NEGADA, NÃO POSSUI  PERTINÊNCIA TÊCNICA)" >PROCESSO CIR DE URGÊNCIA(FOI NEGADA, NÃO POSSUI  PERTINÊNCIA TÊCNICA)</option>
                                     <option value="PROCESSO PROCEDIMENTO NÃO COMTEMPLA 2º AUXILIAR" >PROCESSO PROCEDIMENTO NÃO COMTEMPLA 2º AUXILIAR</option>
                                     <option value="PROCESSO PENDENTE  COM DIVERGÊNCIA ENTRE B.A  DESCRIÇÃO CIRÚRGICA" >PROCESSO PENDENTE  COM DIVERGÊNCIA ENTRE B.A  DESCRIÇÃO CIRÚRGICA</option>
                                     <option value="PROCEDIMENTO SUBSTITUIDO PELO  MEDICO AUDITOR" >PROCEDIMENTO SUBSTITUIDO PELO  MEDICO AUDITOR</option>
                                        <option value="PROCESSO COM FATURAMENTO DIRETO ENTRE O PROFISSIONAL E O CONVÊNIO">PROCESSO COM FATURAMENTO DIRETO ENTRE O PROFISSIONAL E O CONVÊNIO</option>
                                        <option value="PROCESSO  COM FATURAMENTO APENAS DA TAXA DE VIDEO">PROCESSO  COM FATURAMENTO APENAS DA TAXA DE VIDEO</option>
                                        <option value="PROCESSO DA EQUIPE DR DAHER">PROCESSO DA EQUIPE DR DAHER</option>
                                        <option value="PROCESSO PARTICULAR OU MEDSTAR">PROCESSO PARTICULAR OU MEDSTAR</option>


                                    </select>



                            </div>
                            {{-- <div class="form-group" ><label>Número Nota Fiscal</label> <input type="text" name="nota_fiscal"  class="form-control"></div> --}}

                        </div>
                        {{-- <div class="col-md-6">

                        <div class="form-group"><label>Data Pagamento</label> <input type="date"  name="data_pagamento" class="form-control" value="{{date('Y-m-d')}}"></div>
                        <div class="form-group" ><label>Valor Pago</label> <input type="number" step="0.01" name="valor_pago" value="{{$dados[0]['REPASSE']}}" class="form-control"></div>

                        </div> --}}



                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group"><label>Comentários:</label> <textarea  name="comentario"  class="form-control"></textarea></div>
                        </div>
                        <div class="col-md-12">
                        <a href="{{ route('admin.faturamento.index')}}"class="btn btn-default"> Voltar</a>
                            <input type="submit" class="btn btn-info" value="Incluir">
                        </div>
                    </div>



                    <hr>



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
                                    {{-- <th>Valor</th> --}}

                                    <th>Comentário</th>
                                </tr>
                                </thead>
                                <tbody>


                                @forelse($historico as $hist)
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
                                    {{-- <td>
                                        {{$hist->valor_pago}}
                                     </td> --}}
                                    <td width="70%">
                                    <p class="small">
                                        {{$hist->comentario}}
                                    </p>
                                    </td>

                                </tr>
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
