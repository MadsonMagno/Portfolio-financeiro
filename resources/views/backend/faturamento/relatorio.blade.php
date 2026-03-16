@extends('backend.layouts.app')

@section('title', app_name() . ' | ' . __('strings.backend.dashboard.title'))

@section('content')

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    {{-- @if(Auth::user()->id == 18 or Auth::user()->id == 1 or Auth::user()->id == 2932) --}}

        <div class="row">

            <iframe height="1000" width="100%" style="border: 0" src="http://10.0.1.16/#/public/dashboard/MTAuMC4xLjE2/211/%7BF8635B30-67F5-4441-9D0C-C8A52B3069B0%7D/64A08E5F-1E6C-39FA-EB90-108C430EB120-AA4">

            </iframe>


        </div>

    {{-- @endif --}}


@endsection
