@component('mail::message')
# Planilha de Pagamentos

Confira no anexo os valores para emissão da nota fiscal

@component('mail::button', ['url' => 'teste.com.br'])
Visualizar
@endcomponent

Atenciosamente,,<br>
{{ config('app.name') }}
@endcomponent
