<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portal Médico - HDLS</title>

<link href="{{url('')}}/inspinia/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{url('')}}/inspinia/font-awesome/css/font-awesome.css" rel="stylesheet">

    <link href="{{url('')}}/inspinia/css/animate.css" rel="stylesheet">
    <link href="{{url('')}}/inspinia/css/style.css" rel="stylesheet">

</head>

<body class="gray-bg">

    <div class="loginColumns animated fadeInDown">
        <div class="row">

            <div class="col-md-6">
                <h2 class="font-bold">Bem Vindo!</h2>

                <p>
                    Este portal é exclusivo para os Médicos que fazem parte do Hospital Daher Lago Sul!
                </p>

                <p>
                    Utilize os dados de acesso fornecido pelo hospital e caso ainda não possua ou precise resetar a senha, procure a Diretoria Clínica.
                </p>

                <p>
                    Caso tenha dúvidas na utilização procure a equipe de TI ou entre em contato pelos telefones:
                </p>



            </div>
            <div class="col-md-6">
                <div class="ibox-content">
                    <form class="m-t" role="form" method="POST" action="{{ route('frontend.auth.login') }}">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <input id="text" type="text" class="form-control" name="email" value="{{ old('email') }}" required autofocus placeholder="E-mail">
                            @if ($errors->has('email'))
                                <span class="help-block text-danger">
                                    <strong>{{ $errors->first('email') }}</strong>
                                </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <input id="password" type="password" class="form-control" name="password" required placeholder="Senha">
                            @if ($errors->has('password'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('password') }}</strong>
                                </span>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary block full-width m-b">Login</button>

                        <a href="#">
                            <small>Esqueceu a Senha?</small>
                        </a>

                        <p class="text-muted text-center">
                            <small>Não Possui Acesso?</small>
                        </p>
                        <a class="btn btn-sm btn-white btn-block" href="{{route('frontend.auth.register')}}">Solicitar Acesso</a>
                    </form>
                    <p class="m-t">
                        <small>A Solicitação será análisada pela Diretoria Médica</small>
                    </p>
                </div>
            </div>
        </div>
        <hr/>

    </div>

</body>

</html>
