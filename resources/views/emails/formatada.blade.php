<?php

$pos = '';
$cabecalhos = '';
$linhas = [];
$linhas2 = [];
$total = 0;
$subtotal = [];
$total_geral = 0;

$pos = strpos($dados['anexo'], '|');


$cabecalhos =  explode(',', substr($dados['anexo'], 0, $pos) ) ;

$linhas =  explode('|', substr($dados['anexo'], $pos+1, -1)) ;

foreach ($linhas as $key => $value) {
    $linhas2[$key] = explode(',', $value);
}



?>

<html>
    <head>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">

        <style>

            body{
                font-size: 10px;
                font-family: Verdana, Geneva, Tahoma, sans-serif;
                margin-right: 20px;
            }

        </style>

    </head>
    <body>




        <table id="table_formatada" class="table table-striped table-bordered table-xs">
            <thead class="thead-dark">
                <tr>
                    {{-- @foreach($cabecalhos as $cabecalho)
                        <th>{!!$cabecalho!!}</th>
                    @endforeach --}}
                    <th>Atend</th>
                    <th>Paciente</th>
                    <th>Dt Atend</th>
                    <th>Convênio</th>
                    <th>Qtd</th>
                    <th>Proced</th>
                    <th>Ati Med</th>
                    <th>Cod Proced</th>
                    <th>Vlr Honorário</th>
                    <th>Vlr Repasse</th>
                    <th>Cod Repasse</th>
                </tr>
            </thead>
            <tbody>



                @foreach($linhas2 as $key => $linha)






                @if(($key > 0 and $linha[9] != $linhas2[$key-1][9]))



                        <tr>
                            <td colspan="11">{{$linhas2[$key-1][10]}} - SUBTOTAL: {{$total}}</td>
                            <?php $subtotal[] = [$linhas2[$key-1][10],$total]; ?>

                        </tr>

                        <tr>
                            <td>{!! $linha[11] !!}</td>
                            <td>{!! $linha[12] !!}</td>
                            <td>{!! $linha[13] !!}</td>
                            <td>{!! $linha[14] !!}</td>
                            <td>{!! $linha[15] !!}</td>
                            <td>{!! $linha[16] !!}</td>
                            <td>{!! $linha[17] !!}</td>
                            <td>{!! $linha[18] !!}</td>
                            <td>{!! $linha[19] !!}</td>
                            <td>{!! $linha[21] !!}</td>
                            <td>{!! $linha[22] !!}</td>
                        </tr>

                        <?php $total = $linha[21]; ?>




                @else

                    @if($loop->last)
                        <tr>
                            <td>{!! $linha[11] !!}</td>
                            <td>{!! $linha[12] !!}</td>
                            <td>{!! $linha[13] !!}</td>
                            <td>{!! $linha[14] !!}</td>
                            <td>{!! $linha[15] !!}</td>
                            <td>{!! $linha[16] !!}</td>
                            <td>{!! $linha[17] !!}</td>
                            <td>{!! $linha[18] !!}</td>
                            <td>{!! $linha[19] !!}</td>
                            <td>{!! $linha[21] !!}</td>
                            <td>{!! $linha[22] !!}</td>
                        </tr>

                        <?php $total += $linha[21]; ?>

                        @if($key == 0)
                            <tr>
                                <td colspan="11">{{$linhas2[$key][10]}} - SUBTOTAL: {{$total}}</td>
                                <?php $subtotal[] = [$linhas2[$key][10],$total]; ?>

                            </tr>
                        @else
                            <tr>
                                <td colspan="11">{{$linhas2[$key-1][10]}} - SUBTOTAL: {{$total}}</td>
                                <?php $subtotal[] = [$linhas2[$key-1][10], $total ]; ?>

                            </tr>
                        @endif

                    @else
                        <tr>
                            <td>{!! $linha[11] !!}</td>
                            <td>{!! $linha[12] !!}</td>
                            <td>{!! $linha[13] !!}</td>
                            <td>{!! $linha[14] !!}</td>
                            <td>{!! $linha[15] !!}</td>
                            <td>{!! $linha[16] !!}</td>
                            <td>{!! $linha[17] !!}</td>
                            <td>{!! $linha[18] !!}</td>
                            <td>{!! $linha[19] !!}</td>
                            <td>{!! $linha[21] !!}</td>
                            <td>{!! $linha[22] !!}</td>
                        </tr>

                        <?php $total += $linha[21]; ?>

                    @endif


                @endif





                @endforeach
            </tbody>

        </table>

        <div class="row">
            <div class="col-md-4" style="width: 50%">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Médico</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subtotal as $key => $sub)
                        <tr>
                            <td>{!! $sub[0]!!}</td>
                            <td>{!! $sub[1] !!}</td>
                        </tr>
                        <?php $total_geral += $sub[1]; ?>

                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>
                                TOTAL GERAL
                            </th>
                            <th>
                                {{$total_geral}}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>








    </body>



        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>



</html>




