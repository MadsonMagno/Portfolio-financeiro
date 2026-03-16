<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{env('APP_NAME')}}</title>

    <link href="{{url('')}}/inspinia/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{url('')}}/inspinia/font-awesome/css/font-awesome.css" rel="stylesheet">

    <link href="{{url('')}}/inspinia/css/plugins/dataTables/datatables.min.css" rel="stylesheet">

    <link href="{{url('')}}/inspinia/css/animate.css" rel="stylesheet">
    <link href="{{url('')}}/inspinia/css/style.css" rel="stylesheet">

    <link href="{{url('')}}/inspinia/css/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css" rel="stylesheet">

    <link href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/select/1.3.1/css/select.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/rowgroup/1.1.2/css/rowGroup.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/fixedheader/3.1.7/css/fixedHeader.dataTables.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />

    <link href="{{url('')}}/inspinia/css/plugins/datapicker/datepicker3.css" rel="stylesheet">


    @yield('after-style')

</head>

<body class="">

    <div id="app">

    <div id="wrapper">

    {{-- NAVBAR --}}
    <nav class="navbar-default navbar-static-side" role="navigation">
        <div class="sidebar-collapse">
            <ul class="nav metismenu" id="side-menu">
                <li class="nav-header" style="text-align: center;">
                    <div class="dropdown profile-element"> <span>
                    <img alt="image" class="img-circle" src="{{ $logged_in_user->picture }}" />
                             </span>
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <span class="clear"> <span class="block m-t-xs"> <strong class="font-bold">{{ $logged_in_user->name }}</strong>
                             </span> <span class="text-muted text-xs block">{{ $logged_in_user->email }} <b class="caret"></b></span> </span> </a>
                        {{-- <ul class="dropdown-menu animated fadeInRight m-t-xs">
                            <li><a href="profile.html">Perfil</a></li>
                            <li><a href="contacts.html">Configurações</a></li>
                            <li><a href="mailbox.html">Mensagens</a></li>
                            <li class="divider"></li>
                            <li><a href="{{route('frontend.auth.logout')}}">Sair</a></li>
                        </ul> --}}
                    </div>
                    <div class="logo-element">
                        HDLS
                    </div>
                </li>


                <li>
                    <a href="{{route('admin.dashboard')}}"><i class="fa fa-diamond"></i> <span class="nav-label">Dashboard</span></a>
                </li>

                @if($logged_in_user->isMedico() || $logged_in_user->isAdmin() )
                    <li>
                        <a href="{{route('admin.extrato')}}"><i class="fa fa-file-text-o"></i> <span class="nav-label">Extrato</span></a>
                    </li>

                    <li>
                        <a href="{{route('admin.agenda')}}"><i class="fa fa-calendar"></i> <span class="nav-label">Agenda Cirurgica</span></a>
                    </li>

                    {{-- <li>
                        <a href="{{route('admin.agendamento')}}"><i class="fa fa-address-book"></i> <span class="nav-label">Agendamento</span></a>
                    </li> --}}


                @endif



                @if(!$logged_in_user->isMedico())
                    <li>
                        <a href="{{route('admin.pagamento.index')}}"><i class="fa fa-dollar"></i> <span class="nav-label">Repasse</span></a>
                    </li>
                    <li>
                        <a href="{{route('admin.relatorio')}}"><i class="fa fa-file"></i> <span class="nav-label">Financeiro</span></a>
                    </li>


                    <li>
                        <a href="{{route('admin.faturamento.index')}}"><i class="fa fa-dollar"></i> <span class="nav-label">Faturamento</span></a>
                    </li>

                    <li>
                        <a href="{{route('admin.insert')}}"><i class="fa fa-dollar"></i> <span class="nav-label">Cirurgias</span></a>
                    </li>

                    <li>
                        <a href="{{route('admin.faturamento.relatorio')}}"><i class="fa fa-dollar"></i> <span class="nav-label">Painel Cirurgias</span></a>
                    </li>


                @endif





                @if($logged_in_user->isAdmin())

                <li>
                    <a href="{{route('admin.repasse.index')}}"><i class="fa fa-database"></i> <span class="nav-label">Atualizar Banco</span></a>
                </li>

                <li>
                    <a href="index.html"><i class="fa fa-th-large"></i> <span class="nav-label">Admin</span> <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li><a href="{{route('admin.auth.user.index')}}">Usuários</a></li>
                        <li><a href="{{route('admin.auth.role.index')}}">Papéis</a></li>
                        <li><a href="{{route('log-viewer::dashboard')}}">Painel Logs</a></li>
                        <li><a href="{{route('log-viewer::logs.list')}}">Logs</a></li>

                    </ul>
                </li>


                @endif


            </ul>

        </div>
    </nav>

        <div id="page-wrapper" class="gray-bg">
        <div class="row border-bottom">
        <nav class="navbar navbar-static-top  " role="navigation" style="margin-bottom: 0">
        <div class="navbar-header">
            <a class="navbar-minimalize minimalize-styl-2 btn btn-primary " href="#"><i class="fa fa-bars"></i> </a>

        </div>
            <ul class="nav navbar-top-links navbar-right">


                {{-- <li class="dropdown">
                    <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                        <i class="fa fa-bell"></i>  <span class="label label-primary">1</span>
                    </a>
                    <ul class="dropdown-menu dropdown-alerts">
                        <li>
                            <a href="mailbox.html">
                                <div>
                                    <i class="fa fa-envelope fa-fw"></i> You have 16 messages
                                    <span class="pull-right text-muted small">4 minutes ago</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="profile.html">
                                <div>
                                    <i class="fa fa-twitter fa-fw"></i> 3 New Followers
                                    <span class="pull-right text-muted small">12 minutes ago</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="grid_options.html">
                                <div>
                                    <i class="fa fa-upload fa-fw"></i> Server Rebooted
                                    <span class="pull-right text-muted small">4 minutes ago</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <div class="text-center link-block">
                                <a href="notifications.html">
                                    <strong>See All Alerts</strong>
                                    <i class="fa fa-angle-right"></i>
                                </a>
                            </div>
                        </li>
                    </ul>
                </li> --}}


                <li>
                    <a href="{{ route('frontend.auth.logout') }}">
                        <i class="fa fa-sign-out"></i> Sair
                    </a>
                </li>
            </ul>

        </nav>
        </div>

            @yield('subheader')


            <div class="wrapper wrapper-content">

                @include('includes.partials.read-only')
                @include('includes.partials.logged-in-as')
                @include('includes.partials.messages')

            @yield('content')


            </div>

            @include('backend.includes.footer')

        </div>
        </div>



    </div>








        <script src="https://unpkg.com/vue"></script>

        <script src="{{url('')}}/js/app.js"></script>







        <!-- Mainly scripts -->
    <script src="{{url('')}}/inspinia/js/jquery-3.1.1.min.js"></script>
    <script src="{{url('')}}/inspinia/js/bootstrap.min.js"></script>

    <script src="{{url('')}}/inspinia/js/plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="{{url('')}}/inspinia/js/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <script src="{{url('')}}/inspinia/js/plugins/dataTables/datatables.min.js"></script>

    <!-- Custom and plugin javascript -->
    <script src="{{url('')}}/inspinia/js/inspinia.js"></script>
    <script src="{{url('')}}/inspinia/js/plugins/pace/pace.min.js"></script>

    <script src="{{url('')}}/inspinia/js/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

    <script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>

    <script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js"></script>

    <script src="https://cdn.datatables.net/rowgroup/1.1.2/js/dataTables.rowGroup.min.js"></script>

    <script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.colVis.min.js"></script>

    <script src="https://cdn.datatables.net/fixedheader/3.1.7/js/dataTables.fixedHeader.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>



    @yield('after-script')



    <script>

            $(document).ready(function() {



                // Setup - add a text input to each footer cell
                // $('#example thead tr').clone(true).appendTo( '#example thead' );
                // $('#example thead tr:eq(1) th').each( function (i) {

                //     if(i > 2){

                //     var title = $(this).text();
                //     $(this).html( '<input type="text" class="form-control form-control-sm" style="width:50px" placeholder=" " />' );

                //     $( 'input', this ).on( 'keyup change', function () {
                //         if ( table.column(i).search() !== this.value ) {
                //             table
                //                 .column(i)
                //                 .search( this.value )
                //                 .draw();
                //         }
                //     } );

                //     }

                // } );

             var table = $('#prestador_table').DataTable({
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
                    ]
             })


              var table =   $('#example').DataTable( {
                    orderCellsTop: true,
                    fixedHeader: true,
                    stateSave: true,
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
                                var avg = rows
                                    .data()
                                    .pluck(13)
                                    .reduce( function (a, b) {
                                        return a + b*1;
                                    }, 0);

                                return 'Total '+group+': '+
                                    $.fn.dataTable.render.number('.', ',', 2, 'R$').display( avg );
                            },
                            dataSrc: 4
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



                    // "footerCallback": function ( row, data, start, end, display ) {
                    //     var api = this.api(), data;

                    //     // Remove the formatting to get integer data for summation
                    //     var intVal = function ( i ) {
                    //         return typeof i === 'string' ?
                    //             i.replace('.', '').replace(',','.')*1 :
                    //             // i.replace(/\D/g, '')*1 :
                    //             // i.replace(/[\$,]/g, '')*1 :
                    //             typeof i === 'number' ?
                    //                 i : 0;
                    //     };

                    //     // Total over all pages
                    //     total = api
                    //         .column( 3 )
                    //         .data()
                    //         .reduce( function (a, b) {
                    //             return intVal(a) + intVal(b);
                    //         }, 0 );

                    //     // Total over this page
                    //     pageTotal = api
                    //         .column( 3, { page: 'current'} )
                    //         .data()
                    //         .reduce( function (a, b) {
                    //             var tot = intVal(a) + intVal(b);
                    //             return tot.toFixed(2).replace(".", ",");
                    //         }, 0 );

                    //     // Update footer
                    //     $( api.column( 3 ).footer() ).html(
                    //         'R$'+  pageTotal
                    //     );
                    // }






                });


                    new $.fn.dataTable.Buttons( table, {
                    buttons: [

                            {
                                text: '<i class="fa fa-envelope"></i>',
                                titleAttr: 'Enviar Email',
                                action: function ( e, dt, node, config ) {
                                    //var email = prompt('Confirme o email do destinatário')
                                    //console.log(dt.rows({ filter : 'applied' }).data(), dt.column(3).footer())
                                    limpar_campos();


                                    var dados = dt.rows({ selected: true }).data()
                                    // var dados = dt.rows({ filter : 'applied' }).data()

                                    var dados2 = dados;


                                    //TRATAR OS DADOS DO CABEÇAHO PARA ENVIO
                                    var header = dt.columns().header()
                                    // header.splice(0,3)



                                    var headers = ''
                                    $.each(header, function(index, value){
                                        headers += value.innerText + ','
                                    });

                                    var anexo = headers + "|";


                                    //TRATAR OS DADOS DA TABELA PARA ENVIO

                                    $.each(dados2, function( index, value ) {

                                            //value.replace(',',';');
                                            value[14] = value[14].replace('.','').replace(',','.');
                                            value[15] = value[15].replace('.','').replace(',','.');

                                            anexo += value + "|"


                                    });

                                    //var regex = new RegExp(',', 'g');


                                    document.getElementById('anexo').value = anexo



                                    $('#myModal').modal('show')
                                }
                            },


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
                                text: '<i class="fa fa-filter"></i>',
                                titleAttr: 'Auto Filtro',
                                action: function (e, dt, node, config) {
                                    // var table = $('#example').DataTable();
                                    var filtro = $('#example thead tr:eq(-1) th:eq(3) ').html()

                                   if(filtro != '<input type="text" style="width: 100%" placeholder=" ">'){

                                    $('#example thead tr:eq(0)').clone(true).appendTo( '#example thead' );
                                    $('#example thead tr:eq(-1) th').each( function (i) {
                                    // $('#example thead th').each(function (i) {
                                        var title = $(this).attr('id');
                                        var html = $(this).html();
                                        var isInputBox = html.indexOf('<input') != -1;
                                        if (false) {
                                            $(this).html(title);
                                        }
                                        else {

                                            if(i >1){

                                            $(this).html('<input type="text" style="width: 100%" placeholder=" " />');
                                            $('input', this).on('keyup change', function () {
                                                if (table.column(i).search() !== this.value) {
                                                    table
                                                        .column(i)
                                                        .search(this.value)
                                                        .draw();
                                                }
                                            });

                                            }

                                        }
                                    });
                                    window.dispatchEvent(new Event('resize'));  // causes the responsive table to recalculate size

                                    }else{

                                        table.search("").draw();
                                        table.columns().search('').draw();


                                        var filtro = $('#example thead tr:eq(-1) th')

                                        filtro.remove();

                                    }
                                }
                            },
                            {

                                text: '<i class="fa fa-table"></i>',
                                titleAttr: 'Alteração em Massa',
                                action: function (e, dt, node, config) {

                                    var chaves = '';
                                    var valores = '';
                                    var dados = dt.rows({ selected: true }).data()

                                    if(dados.count() == 0){
                                        alert('É necessário selecionar pelo menos um registro para poder fazer a alteração!')
                                    }else{

                                        $.each(dados, function( index, value ) {

                                        chave = value[0].replace('<div style="display: none;">','').replace('</div>','')
                                        valor = value[14]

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
                                        title: 'Relação de Atendimentos',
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
                                            columns: [ 2, 3, 4, 5, 6, 7, 8, 9, 10,11,12,13,14,15,16 ]
                                        }
                                    },
                                    {extend: 'pdf', title: 'Relação de Atendimentos', text: '<i class="fa fa-file-pdf-o"></i> PDF',titleAttr: 'PDF', orientation: 'landscape', pageSize: 'LEGAL',exportOptions: {columns: [ 3,4,5,6,8,9,10,11,12,14,16 ]}},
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








            $(document).ready(function() {
                $('#example_user').DataTable( {
                    searching: false,
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"
                    },

                    "paging": false,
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
                    ],


                });
            });




            window.onload = function() {

                var table = $('#example').DataTable();
                var load = document.getElementById('loading');
                var dados = document.getElementById('tabela');

                table.rowGroup().disable().draw() ;

                load.style.display = 'none';
                dados.style.display = 'block';



            };



            $((function() {
                $("[data-method]").append((function() {
                    return !$(this).find("form").length > 0 ? "\n<form action='" + $(this).attr("href") + "' method='POST' name='delete_item' style='display:none'>\n<input type='hidden' name='_method' value='" + $(this).attr("data-method") + "'>\n<input type='hidden' name='_token' value='" + $('meta[name="csrf-token"]').attr("content") + "'>\n</form>\n" : ""
                })).attr("href", "#").attr("style", "cursor:pointer;").attr("onclick", '$(this).find("form").submit();'), $("form").submit((function() {
                    return $(this).find('input[type="submit"]').attr("disabled", !0), $(this).find('button[type="submit"]').attr("disabled", !0), !0
                })), $("body").on("submit", "form[name=delete_item]", (function(t) {
                    t.preventDefault();
                    var e = this,
                        n = $('a[data-method="delete"]'),
                        r = n.attr("data-trans-button-cancel") ? n.attr("data-trans-button-cancel") : "Cancel",
                        i = n.attr("data-trans-button-confirm") ? n.attr("data-trans-button-confirm") : "Yes, delete",
                        o = n.attr("data-trans-title") ? n.attr("data-trans-title") : "Tem certeza que deseja deletar este item?";
                    Swal.fire({
                        title: o,
                        showCancelButton: !0,
                        confirmButtonText: i,
                        cancelButtonText: r,
                        icon: "warning"
                    }).then((function(t) {
                        t.value && e.submit()
                    }))
                })).on("click", "a[name=confirm_item]", (function(t) {
                    t.preventDefault();
                    var e = $(this),
                        n = e.attr("data-trans-title") ? e.attr("data-trans-title") : "Tem certeza que deseja restaurar este item?",
                        r = e.attr("data-trans-button-cancel") ? e.attr("data-trans-button-cancel") : "Cancel",
                        i = e.attr("data-trans-button-confirm") ? e.attr("data-trans-button-confirm") : "Continue";
                    Swal.fire({
                        title: n,
                        showCancelButton: !0,
                        confirmButtonText: i,
                        cancelButtonText: r,
                        icon: "info"
                    }).then((function(t) {
                        t.value && window.location.assign(e.attr("href"))
                    }))
                })), $('[data-toggle="tooltip"]').tooltip()
            }))

            function enviar(){


                var anexo = document.getElementById('anexo').value
                var email = document.getElementById('email').value
                var mensagem = document.getElementById('mensagem').value
                var token = "{{ csrf_token() }}"

                $.ajax({
                    url: "{{route('admin.sendemail')}}",
                    type: "POST",
                    data: "email=" + email + "&mensagem=" + mensagem + "&anexo=" + anexo + "&_token=" + token,
                    success:function(data){

                            alert("Email Enviado com sucesso!");
                            $('#myModal').modal('hide')

                    },
                    error:function(error)
                    {
                        alert("Não foi possivel enviar o email!");
                            console.log("erro:" + data);
                    }
                });


            }

            // In your Javascript (external .js resource or <script> tag)
            $(document).ready(function() {
                $('#select_prestador').select2({
                    width: 'resolve' // need to override the changed default
                });
            });


            function limpar_campos(){


                document.getElementById('anexo').value = '';
                $('#email').tagsinput('removeAll');
                document.getElementById('mensagem').value = '';

            }

    </script>
</body>

</html>
