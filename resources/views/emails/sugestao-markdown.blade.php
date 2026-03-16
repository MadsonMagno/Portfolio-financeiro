@component('mail::message')
# Sugestão Médica enviada pelo Portal Médico

Médico: {{ $user->first_name }} {{ $user->last_name }}

Email: {{ $user->email }}

<p>Sugestão:</p>

<p>{{ $mensagem }}</p>



Atenciosamente,,<br>
{{ config('app.name') }}
@endcomponent
