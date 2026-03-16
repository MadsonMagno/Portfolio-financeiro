<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Portal Médico - Hospital Daher Homolog</title>

    <!-- Bootstrap core CSS -->
    <link href="{{url('')}}/inspinia/css/bootstrap.min.css" rel="stylesheet">

    <!-- Animation CSS -->
    <link href="{{url('')}}/inspinia/css/animate.css" rel="stylesheet">
    <link href="{{url('')}}/inspinia/font-awesome/css/font-awesome.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="{{url('')}}/inspinia/css/style.css" rel="stylesheet">


</head>
<body id="page-top" class="landing-page no-skin-config" style="background-color: white;">


<div class="navbar-wrapper" style="background-color: white;">
        <nav class="navbar navbar-default navbar-fixed-top" role="navigation" style="background-color: rgb(26, 179, 148);">
            <div class="container">
                @include('includes.partials.messages')

                <div class="navbar-header page-scroll">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                        Primeiros Passos
                      </button>
                </div>
                <div id="navbar" class="navbar-collapse collapse">
                    <div class="navbar-right">
                        <a class="navbar-brand" href="{{route('frontend.auth.login')}}">Acessar</a>

                    </div>
                </div>
            </div>
        </nav>
</div>





<div id="inSlider" class="carousel carousel-fade" data-ride="carousel">
    <ol class="carousel-indicators">
        <li data-target="#inSlider" data-slide-to="0" class="active"></li>
        <li data-target="#inSlider" data-slide-to="1"></li>
    </ol>
    <div class="carousel-inner" role="listbox">
        <div class="item active">
            <div class="container">
                <div class="carousel-caption">


                    </h2>
                    <h1 style="color: white">Portal Médico<br/></h1>



                    <p>
                        <a class="btn btn-lg btn-primary" href="{{route('frontend.auth.login')}}" role="button">Acessar</a>

                    </p>




                </div>
                <div class="">
                <img src="{{url('')}}/inspinia/img/landing/header_one1.jpg" alt="laptop"/>
                </div>
            </div>
            <!-- Set background for slide in css -->
            <div class="header-back one" style="background-size: cover; margin-top:0"></div>

        </div>

    </div>

</div>

<section class="features">
    <div class="container">
        {{-- <div class="row">
            <div class="col-lg-12 text-center">
                <div class="navy-line"></div>
                <h1>APP portal Médico</h1>
                <p>Baixe o APP portal do Médico para Android. </p>
            </div>
        </div> --}}
        <div class="row features-block">
            <div class="col-lg-3 features-text wow fadeInLeft animated" style="visibility: visible; animation-name: fadeInLeft; margin-top: 0px;">
                <small>APP</small>
                <h2>Portal Médico HDLS </h2>
                <p>Acesso ao Mapa de Cirurgias, acompanhe seus agendamentos e tenha acesso as informações financeiras .</p>

            <a href="{{url('')}}/HDLS_PortalMedico.apk" class="btn btn-primary" style="margin-bottom: 50px">Baixar</a>
            </div>
            <div class="col-lg-6 text-right  wow zoomIn animated" style="visibility: visible;">
                <img src="{{url('')}}/inspinia/img/landing/iphone.jpg" width="450" class="img-fluid" alt="dashboard">
            </div>

        </div>
    </div>

</section>







<section id="contact" class="gray-section contact"  style="margin-top:0px">




    <div class="container">
        <div class="row m-b-lg">
            <div class="col-lg-12 text-center">
                <div class="navy-line"></div>
                <h1>Hospital Daher Lago Sul</h1>
                <p>Portal de Serviços Para Médicos.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 text-center">
                <a href="mailto:test@email.com" class="btn btn-primary">Enviar Email</a>
                <p class="m-t-sm">
                    Siga-nos nas Redes Sociais
                </p>
                <ul class="list-inline social-icon">
                    <li><a href="#"><i class="fa fa-twitter"></i></a>
                    </li>
                    <li><a href="#"><i class="fa fa-facebook"></i></a>
                    </li>
                    <li><a href="#"><i class="fa fa-linkedin"></i></a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 col-lg-offset-2 text-center m-t-lg m-b-lg">
                <p><strong>&copy; 2020 Hospital Daher Lago Sul</strong><br/> </p>
            </div>
        </div>
    </div>
</section>


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Primeiros Passos</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <iframe width="540" height="315" src="https://www.youtube.com/embed/ifzqCTgw2ts" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

        </div>
      </div>
    </div>
  </div>



<!-- Mainly scripts -->
<script src="{{url('')}}/inspinia/js/jquery-3.1.1.min.js"></script>
<script src="{{url('')}}/inspinia/js/bootstrap.min.js"></script>
<script src="{{url('')}}/inspinia/js/plugins/metisMenu/jquery.metisMenu.js"></script>
<script src="{{url('')}}/inspinia/js/plugins/slimscroll/jquery.slimscroll.min.js"></script>

<!-- Custom and plugin javascript -->
<script src="{{url('')}}/inspinia/js/inspinia.js"></script>
<script src="{{url('')}}/inspinia/js/plugins/pace/pace.min.js"></script>
<script src="{{url('')}}/inspinia/js/plugins/wow/wow.min.js"></script>


<script>

    $(document).ready(function () {

        $('body').scrollspy({
            target: '.navbar-fixed-top',
            offset: 80
        });

        // Page scrolling feature
        $('a.page-scroll').bind('click', function(event) {
            var link = $(this);
            $('html, body').stop().animate({
                scrollTop: $(link.attr('href')).offset().top - 50
            }, 500);
            event.preventDefault();
            $("#navbar").collapse('hide');
        });
    });

    var cbpAnimatedHeader = (function() {
        var docElem = document.documentElement,
                header = document.querySelector( '.navbar-default' ),
                didScroll = false,
                changeHeaderOn = 200;
        function init() {
            window.addEventListener( 'scroll', function( event ) {
                if( !didScroll ) {
                    didScroll = true;
                    setTimeout( scrollPage, 250 );
                }
            }, false );
        }
        function scrollPage() {
            var sy = scrollY();
            if ( sy >= changeHeaderOn ) {
                $(header).addClass('navbar-scroll')
            }
            else {
                $(header).removeClass('navbar-scroll')
            }
            didScroll = false;
        }
        function scrollY() {
            return window.pageYOffset || docElem.scrollTop;
        }
        init();

    })();

    // Activate WOW.js plugin for animation on scrol
    new WOW().init();

</script>

</body>
</html>

