@extends('backend.layouts.app')


@section('content')

<style>
    th { white-space: nowrap; }
</style>

{{-- <div class="row">
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">

                <h5>Aguardando</h5>
            </div>
            <div class="ibox-content">
            <h1 class="no-margins">R$ {{$grupos['AG'] ?? ''}}</h1>

                <small>Total Aguardando</small>
            </div>
        </div>
    </div>


    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">

                <h5>Pendente</h5>
            </div>
            <div class="ibox-content">
            <h1 class="no-margins">R$ {{ $grupos['PE'] ?? ''}}</h1>

                <small>Total Pendente</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">

                <h5>Comprometido</h5>
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">R$ {{$grupos['CO'] ?? ''}}</h1>

                <small>Total a Comprometido</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">

                <h5>Quitado</h5>
            </div>
            <div class="ibox-content">
            <h1 class="no-margins">R$ {{$grupos['QT'] ?? ''}}</h1>

                <small>Total Quitado</small>
            </div>
        </div>
    </div>

</div> --}}

<form method="GET" action="{{route('admin.pagamento.index')}}">
@csrf
<div class="ibox collapsed">

    <a class="collapse-link">
    <div class="ibox-title">


        <h4>
            FILTROS
        </h4>



    </div>
    </a>


    <div class="ibox-content">

        <div class="row">
            <div class="col-sm-3">
                <div class="form-group">
                    <label class="col-form-label" for="customer">Data</label>
                    <select class="form-control" name="data" required>

                        <option value="DT_ATENDIMENTO">Data do Atendimento</option>
                        <option value="DATA_REPASSE" >Data do Repasse</option>

                    </select>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label class="col-form-label" for="date_added">Date Inicial</label>
                    <div class="input-group date">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input  type="date" name="data_ini" class="form-control" value="{{$data_ini}}">
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label class="col-form-label" for="date_modified">Date Final</label>
                    <div class="input-group date">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input  type="date" name="data_fim" class="form-control" value="{{$data_fim}}">
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label class="col-form-label" for="customer">Status</label>
                    <select class="form-control" name="status" required>

                        <option value="%%" @if($status == '%%') selected @endif>Todos</option>
                        <option value="Quitado" @if($status == 'Quitado') selected @endif>Quitado</option>
                        <option value="Aguardando"  @if($status == 'Aguardando') selected @endif>Aguardando</option>
                        <option value="Pendente"  @if($status == 'Pendente') selected @endif>Pendente</option>
                        <option value="Comprometido"  @if($status == 'Comprometido') selected @endif>Comprometido</option>

                    </select>
                </div>
            </div>
        </div>
        <div class="row">

            <div class="col-sm-3">
                <div class="form-group">
                    <label class="col-form-label" for="customer">Tipo de Prestador</label>
                    <select class="form-control" name="tipo_prestador" required>

                        <option value="CD_PRESTADOR">Prestador Executante</option>
                        <option value="CD_PRESTADOR_REPASSE" >Prestador do Repasse</option>

                    </select>
                </div>
            </div>


            <div class="col-sm-6">
                <div class="form-group">

                    <label class="col-form-label" for="customer">Prestador</label>
                    <select id="select_prestador" style="width: 100%" class="form-control" name="prestador" required>
                        <option value="%%">Todos</option>
                        @foreach($prestadores as $prestad)
                            <option value="{{$prestad['CD_PRESTADOR']}}" @if($prestador == $prestad['CD_PRESTADOR']) selected @endif>{{$prestad['CD_PRESTADOR']}} - {{$prestad['NM_PRESTADOR']}}</option>
                        @endforeach

                    </select>
                </div>
            </div>
            <div class="col-sm-3">

                <br>
                <input type="submit"  value="Filtrar" class="btn btn-block btn-primary">

            </div>
        </div>

    </div>


</div>



</form>

<div class="ibox">
    <div class="ibox-title">
        <div class="row">
            <div class="col-sm-5">
                <h4 class="card-title mb-0">
                    Extrato de Pagamentos
                </h4>
            </div><!--col-->

            <div class="col-sm-7">
                <div class="pull-right" id="tableActions"></div>
            </div><!--col-->
        </div><!--row-->
    </div>


    <div class="ibox-content">

        <div class="" id="loading" style="text-align:center; margin-top:40px; margin-bottom:400px">

            <h1>Carregando...</h1>
        </div>


        <div class="row">

            <div class="col-md-12">

                <table id="example" class="table table-striped table-bordered table-sm table-hover display responsive nowrap" style="width:100%">
                    <thead>
                    <tr>

                        <th></th>
                        <th></th>
                        <th></th>
                        <th>Cod Pre</th>
                        <th>Prestador</th>


                        <th>Atend</th>
                        <th>Paciente</th>
                        <th>Dt Atend</th>
                        <th>Convênio</th>
                        <th>Qtd</th>
                        <th>Procedimento</th>
                        <th>Ati Med</th>
                        <th>Cod Proced</th>
                        <th>Vlr Proced</th>
                        <th>Vlr Honorário</th>
                        <th>Vlr Repasse</th>

                        <th>Cod Repasse</th>
                        <th>Cod Prest Repasse</th>
                        <th>Prest Repasse</th>


                    </tr>
                    </thead>
                    <tbody>
                        @foreach($dados as $dado)
                        <tr>


                            <td><div style="display: none">{{$dado['chave']}}</div> </td>
                        <td><a href="{{route('admin.pagamento.edit', $dado['chave'])}}" title="Acessar"  class="btn btn-xs btn-default"> <i class="fa fa-edit"></i> </button> </td>
                            <td>
                                @if($dado['status'])
                                    <span class="label label-{{$dado['label']}}"> {{$dado['status']}}</span>
                                @endif
                            </td>

                            <td>{{$dado['CD_PRESTADOR']}}</td>
                            <td>{{$dado['PRESTADOR']}}</td>



                            <td  style="text-align: right">{{$dado['CD_ATENDIMENTO']}}</td>
                            <td>{{$dado['PACIENTE']}}</td>
                            <td>{{$dado['DT_ATENDIMENTO']}}</td>
                            <td>{{$dado['CONVENIO']}}</td>
                            <td>{{$dado['QT_LANCAMENTO']}}</td>

                            <td>{{$dado['PROCEDIMENTO']}}</td>
                            <td>{{$dado['DS_ATI_MED']}}</td>

                            <td>{{$dado['CD_PRO_FAT']}}</td>
                            <td style="text-align: right">{{$dado['VL_FATURADO_INT']}}</td>
                            <td style="text-align: right">{{$dado['REPASSE']}}</td>
                            <td style="text-align: right">{{$dado['pago']}}</td>
                            {{-- <td>{{$dado['DATA_REPASSE']}}</td> --}}
                            <td>{{$dado['CD_REPASSE']}}</td>
                            <td>{{$dado['CD_PRESTADOR_REPASSE']}}</td>
                            <td>{{$dado['NM_PRESTADOR']}}</td>

                        </tr>
                        @endforeach
                    </tbody>
                    {{-- <tfoot>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th style="text-align: right"></th>
                            <th style="text-align: right"></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>

                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>

                        </tr>
                    </tfoot> --}}
                </table>

                <div class="col-md-12">

                        Legenda: <br>

                        <span style="margin-top: 3px" class="label label-default">NG</span> = Repasse Gerado <br>
                        <span style="margin-top: 3px" class="label label-danger">PE</span> = Em processamento no Financeiro <br>
                        <span style="margin-top: 3px" class="label label-success">AG</span> = NF Solicitada Ao Prestador <br>
                        <span style="margin-top: 3px" class="label label-info">QT</span> = Quitado <br>

                </div><!--col-->

            </div>




        </div><!--row-->

    </div><!--card-body-->
</div><!--card-->

<div class="modal inmodal" id="myModal" tabindex="-1" role="dialog" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
    <div class="modal-content animated bounceInRight">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
                {{-- <i class="fa fa-laptop modal-icon"></i> --}}
                <h4 class="modal-title">Enviar Tabela por Email</h4>
                <small class="font-bold text-danger">Atenção! A tabela será enviada considerando os filtros aplicados.</small>
            </div>
            <div class="modal-body">


                        <div class="row">
                            <div class="col-md-9">
                                <label>Destinatário</label>
                                <input type="text" data-role="tagsinput" id="email" name="email" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label></label>
                                <button type="button" data-toggle="modal" data-target="#DestinatarioModal" style="margin-top: 5px" class="btn btn-primary">Selecionar!
                                </button>
                            </div>
                        </div>



                        <div class="form-group">
                            <label>Mensagem</label>
                             <textarea id="mensagem"  class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label>anexo</label>
                             <input type="hidden" id="anexo"  class="form-control" rows="3">
                        </div>
                        <span>Anexo: Tabela.pdf</span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                <button type="button" onclick="enviar()" class="btn btn-primary">Enviar</button>
            </div>
        </div>
    </div>
</div>

<destinatario-modal></destinatario-modal>


    <div class="row">
        <div class="col-md-11">
            <repasse-form
            myurl="{{url()->current()}}"
            ></repasse-form>
        </div>
    </div>

@endsection

@section('after-script')

<script>
    function add_tag(email){
        $('#email').tagsinput('add', email);
    }
</script>

@endsection
