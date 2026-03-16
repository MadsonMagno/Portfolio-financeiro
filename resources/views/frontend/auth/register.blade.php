<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portal Médico | HDLS</title>

    <link href="{{url('')}}/inspinia/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{url('')}}/inspinia/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="{{url('')}}/inspinia/css/plugins/iCheck/custom.css" rel="stylesheet">
    <link href="{{url('')}}/inspinia/css/animate.css" rel="stylesheet">
    <link href="{{url('')}}/inspinia/css/style.css" rel="stylesheet">

</head>

<body class="gray-bg">

    @include('includes.partials.messages')

    <div class="middle-box text-center loginscreen   animated fadeInDown">
        <div>
            <div>

                {{-- <h1 class="logo-name">HDLS</h1> --}}

            </div>
            <h3>Solicitação de Acesso</h3>
            <p>Preencha os dados abaixo para análise.</p>
            <form class="m-t" role="form" method="POST" action="{{ route('frontend.auth.register.post') }}">
                {{ csrf_field() }}
                <div class="form-group">
                    <input type="text" class="form-control" name="first_name" placeholder="Nome" required="" value="{{ old('first_name') }}" id="first_name">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="last_name" placeholder="Sobrenome" required="" value="{{ old('last_name') }}" id="last_name">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="cpf" placeholder="CPF" required="" id="cpf" value="{{ old('cpf') }}">
                </div>
                <div class="form-group">
                    <input type="email" class="form-control" name="email" placeholder="Email" required=""  value="{{ old('email') }}" id="email">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Senha" required="">
                </div>

                <div class="form-group">
                    <input id="password-confirm" type="password" class="form-control" placeholder="Re-insira Senha" name="password_confirmation" required>
                </div>




                <button type="submit" class="btn btn-primary block full-width m-b">Confirmar Solicitação</button>

                <p class="text-muted text-center"><small>Já possui conta?</small></p>
                <a class="btn btn-sm btn-white btn-block" href="{{route('frontend.auth.login')}}">Login</a>
            </form>

        </div>
    </div>

    <!-- Mainly scripts -->
    <script src="{{url('')}}/inspinia/js/jquery-3.1.1.min.js"></script>
    <script src="{{url('')}}/inspinia/js/bootstrap.min.js"></script>
    <!-- iCheck -->
    <script src="{{url('')}}/inspinia/js/plugins/iCheck/icheck.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.i-checks').iCheck({
                checkboxClass: 'icheckbox_square-green',
                radioClass: 'iradio_square-green',
            });
        });
    </script>
</body>

</html>



{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">Register</div>

                <div class="panel-body">
                    <form class="form-horizontal" method="POST" action="{{ route('register') }}">
                        {{ csrf_field() }}

                        <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                            <label for="name" class="col-md-4 control-label">Name</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus>

                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">E-Mail Address</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>

                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                            <label for="password" class="col-md-4 control-label">Password</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control" name="password" required>

                                @if ($errors->has('password'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <button type="submit" class="btn btn-primary">
                                    Register
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection --}}
