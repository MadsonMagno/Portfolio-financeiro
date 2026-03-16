@extends('backend.layouts.app')


@section('content')

<div class="container">
    <repasse-pesquisa></repasse-pesquisa>
    <div class="row">
        <div class="col-md-11">
            <repasse-form
            myurl="{{url()->current()}}"
            ></repasse-form>
        </div>
    </div>

</div>





@endsection

@section('after-script')
    <script>

        function setarChave(chave, pago){
            document.getElementById('chave').value = chave;
            document.getElementById('valor_pago').value = pago;
        }


    </script>
@endsection
