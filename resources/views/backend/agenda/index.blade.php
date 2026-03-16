@extends('backend.layouts.app')

@section('after-style')
    <link href="{{url('')}}/inspinia/css/plugins/fullcalendar/fullcalendar.css" rel="stylesheet">
    <link href="{{url('')}}/inspinia/css/plugins/fullcalendar/fullcalendar.print.css" rel='stylesheet' media='print'>
@endsection

@section('content')

<div class="row">
    <div class="col-lg-12" >
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Calendário de Cirurgias </h5>
                <div class="ibox-tools">
                    <a class="collapse-link">
                        <i class="fa fa-chevron-up"></i>
                    </a>
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-wrench"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="#">Config option 1</a>
                        </li>
                        <li><a href="#">Config option 2</a>
                        </li>
                    </ul>
                    <a class="close-link">
                        <i class="fa fa-times"></i>
                    </a>
                </div>
            </div>
            <div class="ibox-content">
                <div id="calendar"></div>
            </div>
        </div>
    </div>

</div>



@endsection


@section('after-script')

<!-- Full Calendar -->
<script src="{{url('')}}/inspinia/js/plugins/fullcalendar/moment.min.js"></script>
<script src="{{url('')}}/inspinia/js/plugins/fullcalendar/fullcalendar.min.js"></script>
{{-- <script src="{{url('')}}/inspinia/js/plugins/fullcalendar/main.js"></script> --}}
<script src="{{url('')}}/inspinia/js/plugins/fullcalendar/pt-br.js"></script>

<script>


    /* initialize the calendar
         -----------------------------------------------------------------*/
         var date = new Date();
        var d = date.getDate();
        var m = date.getMonth();
        var y = date.getFullYear();

        $('#calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay'
            },
            editable: false,
            droppable: true, // this allows things to be dropped onto the calendar
            locale: 'pt-br',
            timeZone: 'UTC',
            drop: function() {
                // is the "remove after drop" checkbox checked?
                if ($('#drop-remove').is(':checked')) {
                    // if so, remove the element from the "Draggable Events" list
                    $(this).remove();
                }
            },
            events: {!!$events!!},

            eventClick: function(info) {
            alert("Paciente: \n" + info.title);

            },
            buttonText: {
            prev: "Anterior",
            next: "Próximo",
            today: "Hoje",
            month: "Mês",
            week: "Semana",
            day: "Dia",
            list: "Lista"
            },
            weekLabel: "Sm",
            allDayText: "dia inteiro",
            eventLimitText: function (n) {
                return "mais +" + n;
            },
            noEventsMessage: "Não há eventos para mostrar"

        });

</script>

@endsection
